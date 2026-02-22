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
    Schema::create('primary_medical_info', function (Blueprint $table) {
        $table->id('pmd_id');

        $table->unsignedBigInteger('visit_id');
        $table->unsignedBigInteger('user_id'); // nurse/assistant
        $table->string('bp')->nullable();
        $table->integer('spo2')->nullable();
        $table->integer('glucose')->nullable();
        $table->decimal('temperature', 4, 1)->nullable();
        $table->decimal('weight', 5, 2)->nullable();
        $table->integer('pulse')->nullable();

        $table->timestamps();

        $table->foreign('visit_id')->references('visit_id')->on('visits')->onDelete('cascade');
        $table->foreign('user_id')->references('user_id')->on('users')->onDelete('restrict');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('primary_medical_info');
    }
};
