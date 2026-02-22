<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id('user_id');

        $table->string('name');                 // full name (display)
        $table->string('user_name')->unique();  // login username
        $table->string('password_hash');

        $table->unsignedBigInteger('type_id');
        $table->string('user_status')->default('active');

        $table->timestamps();

        $table->foreign('type_id')
              ->references('type_id')
              ->on('user_types')
              ->onDelete('restrict');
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
