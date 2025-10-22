<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('id', 12)->primary(); // NanoID via HasNanoId trait
            $table->timestamps(); // created_at, updated_at
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->foreignEnumId('type_id'); // smallint unsigned
            $table->foreignEnumId('status_id')->default(1); // 1 = pending
            $table->rememberToken();

            $table->foreign('type_id')->references('id')->on('user_types');
            $table->foreign('status_id')->references('id')->on('user_statuses');
            $table->index('type_id');
            $table->index('status_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
