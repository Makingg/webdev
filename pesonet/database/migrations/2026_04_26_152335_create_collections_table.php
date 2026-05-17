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
        Schema::create('collections', function (Blueprint $table) {
            $table->id('collection_id');
            $table->string('terminal_number', 10);
            $table->date('collection_date');
            $table->decimal('amount_collected', 10, 2);
            $table->timestamps();
            
            $table->foreign('terminal_number')->references('terminal_number')->on('units')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
