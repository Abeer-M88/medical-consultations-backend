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
    Schema::create('patients', function (Blueprint $table) {
        $table->id('patient_id');

        // Link to user account if patient portal is enabled
        $table->unsignedBigInteger('user_id')->nullable()->unique();

        $table->string('national_number')->unique();
        $table->string('first_name');
        $table->string('surname');
        $table->string('father_name')->nullable();
        $table->string('mother_name')->nullable();
        $table->string('gender', 10); // keep as string for simplicity
        $table->date('dob')->nullable();
        $table->string('phone_number')->nullable();
        $table->string('address')->nullable();

        $table->timestamps();

        $table->foreign('user_id')
              ->references('user_id')
              ->on('users')
              ->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::dropIfExists('patients');
}

};
