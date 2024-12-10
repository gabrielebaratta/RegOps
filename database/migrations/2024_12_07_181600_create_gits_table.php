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
        Schema::create('gits', function (Blueprint $table) {
            $table->id();
            $table->tinyText('platform');
            $table->tinyText('access_token')->nullable();
            $table->tinyText('address')->nullable(false);
            $table->unsignedInteger('external_id');
            $table->unsignedBigInteger('project_id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade'); // Chiave esterna
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gits');
    }
};
