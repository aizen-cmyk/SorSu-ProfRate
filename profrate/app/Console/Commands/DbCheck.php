<?php

namespace App\Console\Commands;

use PDO;
use PDOException;
use Illuminate\Console\Command;

class DbCheck extends Command
{
    protected $signature = 'db:check';

    protected $description = 'Check MySQL reachability, database existence, and pending migrations';

    public function handle(): int
    {
        $host = (string) config('database.connections.mysql.host');
        $port = (string) config('database.connections.mysql.port');
        $database = (string) config('database.connections.mysql.database');
        $username = (string) config('database.connections.mysql.username');
        $password = (string) config('database.connections.mysql.password');

        $this->line("Host: {$host}");
        $this->line("Port: {$port}");
        $this->line("Database: {$database}");

        try {
            $pdo = $this->connect($host, $port, $username, $password);
            $this->info('MySQL reachable: yes');

            $databaseExists = $pdo->prepare(
                'SELECT 1 FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?'
            );
            $databaseExists->execute([$database]);
            $exists = $databaseExists->fetchColumn() !== false;
            $this->line('Database exists: '.($exists ? 'yes' : 'no'));

            $migrationFiles = glob(database_path('migrations/*.php')) ?: [];
            $migrationNames = array_map(
                static fn (string $file): string => basename($file, '.php'),
                $migrationFiles,
            );
            $appliedMigrations = [];

            if ($exists) {
                $quotedDatabase = '`'.str_replace('`', '``', $database).'`';
                $table = $pdo->query(
                    "SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = "
                    .$pdo->quote($database)
                    ." AND TABLE_NAME = 'migrations'"
                );

                if ($table->fetchColumn() !== false) {
                    $appliedMigrations = $pdo
                        ->query("SELECT migration FROM {$quotedDatabase}.`migrations`")
                        ->fetchAll(PDO::FETCH_COLUMN);
                }
            }

            $pendingCount = count(array_diff($migrationNames, $appliedMigrations));
            $this->line("Pending migrations: {$pendingCount}");

            return self::SUCCESS;
        } catch (PDOException $exception) {
            $message = $password === ''
                ? $exception->getMessage()
                : str_replace($password, '[redacted]', $exception->getMessage());

            $this->error('MySQL reachable: no');
            $this->line("Database exists: unknown");
            $this->line('Pending migrations: unknown');
            $this->error("Connection error: {$message}");

            return self::FAILURE;
        }
    }

    private function connect(string $host, string $port, string $username, string $password): PDO
    {
        $socket = (string) config('database.connections.mysql.unix_socket');
        $dsn = $socket !== ''
            ? 'mysql:unix_socket='.$socket.';charset=utf8mb4'
            : "mysql:host={$host};port={$port};charset=utf8mb4";
        $options = config('database.connections.mysql.options', []);
        $options[PDO::ATTR_TIMEOUT] = 5;
        $options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;

        return new PDO($dsn, $username, $password, $options);
    }
}
