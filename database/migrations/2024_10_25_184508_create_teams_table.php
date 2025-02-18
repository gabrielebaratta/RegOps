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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->tinyText("name")->nullable(false);
            $table->tinyText("role")->nullable(false);
            $table->tinyText("responsibilities")->nullable(false);
            $table->string("email")->unique(); // Aggiunta colonna email con UNIQUE
            $table->unsignedBigInteger('project_id'); // Colonna chiave esterna
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
