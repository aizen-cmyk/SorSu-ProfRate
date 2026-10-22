<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('Build a respectful campus community.');
})->purpose('Display an inspirational message');
