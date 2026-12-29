<?php

namespace CasaPublicadoraBrasileira\PortalUtils\Commands;

use CasaPublicadoraBrasileira\PortalUtils\Models\Cacheable;
use Illuminate\Console\Command;

class ClearModelCache extends Command
{
    protected $signature = 'model-cache:clear {model : Nome da model (ex: Product ou Store/Product)} {key? : Id ou chave; sem ela, limpa todos}';
    protected $description = 'Limpa o cache de uma model que usa a trait Cacheable';

    public function handle()
    {
        $model = 'App\\Models\\' . str_replace('/', '\\', $this->argument('model'));
        $key = $this->argument('key');

        if (!class_exists($model) || !in_array(Cacheable::class, class_uses_recursive($model))) {
            $this->error("A model {$model} não existe ou não usa a trait Cacheable.");

            return self::FAILURE;
        }

        $model::clearCached($key);
        $this->info($key ? "Cache de {$model} {$key} limpo." : "Cache de {$model} limpo.");

        return self::SUCCESS;
    }
}
