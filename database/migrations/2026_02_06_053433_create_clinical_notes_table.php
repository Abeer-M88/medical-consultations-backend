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
    Schema::create('clinical_notes', function (Blueprint $table) {
        $table->id('clinical_notes_id');

        $table->timestamp('note_time')->useCurrent();

        $table->unsignedBigInteger('visit_id');
        $table->unsignedBigInteger('user_id');   // doctor

        $table->text('visit_reason')->nullable();
        $table->text('medical_history')->nullable();
        $table->text('medications')->nullable();
        $table->text('exam_notes')->nullable();
        $table->text('diagnosis')->nullable();
        $table->text('prescription')->nullable();
        $table->text('referrals')->nullable();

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
        Schema::dropIfExists('clinical_notes');
    }
};
