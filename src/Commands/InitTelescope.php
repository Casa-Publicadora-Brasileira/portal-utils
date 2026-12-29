<?php

namespace CasaPublicadoraBrasileira\PortalUtils\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class InitTelescope extends Command
{
    protected $signature = 'telescope:init';
    protected $description = 'Cria o SQLite local e as tabelas do Telescope';

    public function handle()
    {
        if (!app()->environment('local')) {
            $this->error('O Telescope só grava no ambiente local.');

            return self::FAILURE;
        }

        $databasePath = database_path('database.sqlite');

        if (config('telescope.storage.database.connection') !== 'sqlite' || DB::connection('sqlite')->getDatabaseName() !== $databasePath) {
            $this->error('Nada foi criado. O Telescope deve usar a conexão sqlite, com o arquivo database/database.sqlite.');

            return self::FAILURE;
        }

        if (!File::exists($databasePath)) {
            File::put($databasePath, '');
        }

        return $this->call('migrate', [
            '--database' => 'sqlite',
            '--path' => 'vendor/laravel/telescope/database/migrations',
        ]);
    }
}
