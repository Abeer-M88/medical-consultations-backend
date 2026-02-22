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
    Schema::create('visits', function (Blueprint $table) {
        $table->id('visit_id');
        $table->timestamp('visit_time')->useCurrent();

        $table->unsignedBigInteger('patient_id');

        $table->timestamps();

        $table->foreign('patient_id')
              ->references('patient_id')
              ->on('patients')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
