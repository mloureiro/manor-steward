<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_types', function (Blueprint $table) {
            $table->enumId(); // smallint unsigned primary key
            $table->string('value', 50)->unique();
        });

        // Seed initial types with deterministic IDs
        // These IDs match the UserTypeEnum backing values
        DB::table('user_types')->insert([
            ['id' => 1, 'value' => 'account_holder'],
            ['id' => 2, 'value' => 'brand_admin'],
            ['id' => 3, 'value' => 'hotel_manager'],
            ['id' => 4, 'value' => 'hotel_staff'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_types');
    }
};
