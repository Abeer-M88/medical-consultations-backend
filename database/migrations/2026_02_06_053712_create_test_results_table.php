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
    Schema::create('test_results', function (Blueprint $table) {
        $table->id('test_id');

        $table->unsignedBigInteger('visit_id');

        $table->string('test_type');
        $table->timestamp('test_time')->useCurrent();
        $table->text('test_result')->nullable();
        $table->string('test_attachment')->nullable();

        $table->timestamps();

        $table->foreign('visit_id')->references('visit_id')->on('visits')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};
