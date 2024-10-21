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
        Schema::create('design_phases', function (Blueprint $table) {
            $table->id();
            $table->tinyText("title")->nullable(false);
            $table->text("description")->nullable(false);
            $table->text("review_method")->nullable(false);
            $table->date("estimated_completion_date")->nullable(false);


            $table->unsignedBigInteger('system_id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('system_id')->references('id')->on('systems')->onDelete('cascade'); // Chiave esterna
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_phases');
    }
};
