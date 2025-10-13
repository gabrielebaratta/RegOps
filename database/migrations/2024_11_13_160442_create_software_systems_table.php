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
        Schema::create('software_systems', function (Blueprint $table) {
            $table->id();
            $table->tinyText('name');
            $table->text('description');
            $table->string('color')->default('#f3f4f6'); // Aggiungi la colonna per il colore
            $table->unsignedBigInteger('project_id')->nullable(); // Aggiungi la colonna per la chiave esterna
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade'); // Chiave esterna
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software_systems');
    }
};
