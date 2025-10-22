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
        Schema::create('user_statuses', function (Blueprint $table) {
            $table->enumId(); // smallint unsigned primary key
            $table->string('value', 50)->unique();
        });

        // Seed initial statuses with deterministic IDs
        // These IDs match the UserStatusEnum backing values
        DB::table('user_statuses')->insert([
            ['id' => 1, 'value' => 'pending'],
            ['id' => 2, 'value' => 'active'],
            ['id' => 3, 'value' => 'suspended'],
            ['id' => 4, 'value' => 'deactivated'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_statuses');
    }
};
