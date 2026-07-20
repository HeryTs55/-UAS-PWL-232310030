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
    Schema::create('kpis', function (Blueprint $table) {
        $table->id();

        $table->foreignId('collector_id')->constrained()->cascadeOnDelete();

        $table->decimal('achievement',5,2);

        $table->decimal('kpi_score',5,2);

        $table->string('period');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpis');
    }
};
