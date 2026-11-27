
<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('senai:status', function () {
    $this->info('Plataforma SENAI Asset Manager');
    $this->line('Ambiente: ' . env('APP_ENV'));
    $this->line('Ativos operacionais: 45');
});
