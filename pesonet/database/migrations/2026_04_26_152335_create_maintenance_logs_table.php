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
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->string('log_id', 10)->primary();
            $table->string('terminal_number', 10);
            $table->string('status', 30);
            $table->text('notes')->nullable();
            $table->date('log_date');
            $table->timestamps();
            
            $table->foreign('terminal_number')->references('terminal_number')->on('units')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
    }
};
