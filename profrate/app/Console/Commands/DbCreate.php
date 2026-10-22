<?php

namespace App\Console\Commands;

use PDO;
use PDOException;
use Illuminate\Console\Command;

class DbCreate extends Command
{
    protected $signature = 'db:create';

    protected $description = 'Create the configured MySQL database if it does not exist';

    public function handle(): int
    {
        $host = (string) config('database.connections.mysql.host');
        $port = (string) config('database.connections.mysql.port');
        $database = (string) config('database.connections.mysql.database');
        $username = (string) config('database.connections.mysql.username');
        $password = (string) config('database.connections.mysql.password');

        if ($database === '' || preg_match('/\A[A-Za-z0-9_]+\z/', $database) !== 1) {
            $this->error('Database name must contain only letters, digits, and underscores.');

            return self::FAILURE;
        }

        try {
            $socket = (string) config('database.connections.mysql.unix_socket');
            $dsn = $socket !== ''
                ? 'mysql:unix_socket='.$socket.';charset=utf8mb4'
                : "mysql:host={$host};port={$port};charset=utf8mb4";
            $options = config('database.connections.mysql.options', []);
            $options[PDO::ATTR_TIMEOUT] = 5;
            $options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
            $pdo = new PDO($dsn, $username, $password, $options);

            $pdo->exec(
                "CREATE DATABASE IF NOT EXISTS `{$database}` "
                .'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );

            $this->info("Database ready: {$database} (host {$host}, port {$port}).");

            return self::SUCCESS;
        } catch (PDOException $exception) {
            $message = $password === ''
                ? $exception->getMessage()
                : str_replace($password, '[redacted]', $exception->getMessage());

            $this->error("Database creation failed: {$message}");

            return self::FAILURE;
        }
    }
}
