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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('line_id')->constrained('lines')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('finish_date');
            $table->unsignedInteger('qty_total_target');
            $table->enum('status', ['PLANNED', 'RUNNING', 'DONE'])->default('PLANNED');
            $table->timestamps();
            $table->index(['line_id', 'start_date']);
            $table->index(['line_id', 'finish_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
