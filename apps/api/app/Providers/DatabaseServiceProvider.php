<?php

namespace App\Providers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class DatabaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerBlueprintMacros();
    }

    /**
     * Register custom Blueprint macros.
     */
    protected function registerBlueprintMacros(): void
    {
        // Override the default id() method to use NanoID
        Blueprint::macro('id', function (string $column = 'id') {
            return $this->string($column, 12)->primary();
        });

        // Override foreignId() to use NanoID columns
        Blueprint::macro('foreignId', function (string $column) {
            return $this->string($column, 12)->index();
        });

        // Add autoIncrementId() for pivot tables and special cases
        Blueprint::macro('autoIncrementId', function (string $column = 'id') {
            return $this->bigIncrements($column);
        });
    }
}
