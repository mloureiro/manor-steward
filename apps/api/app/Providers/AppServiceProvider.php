<?php

namespace App\Providers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerBlueprintMacros();
    }

    /**
     * Register custom Blueprint macros for database migrations.
     */
    protected function registerBlueprintMacros(): void
    {
        // Macro for enum/lookup table primary keys (smallint unsigned)
        // Used for tables that back PHP enums with deterministic IDs
        Blueprint::macro('enumId', function (string $column = 'id') {
            return $this->unsignedSmallInteger($column)->primary();
        });

        // Macro for foreign keys to enum/lookup tables
        // Ensures consistent type with enum table primary keys
        Blueprint::macro('foreignEnumId', function (string $column) {
            return $this->unsignedSmallInteger($column);
        });
    }
}
