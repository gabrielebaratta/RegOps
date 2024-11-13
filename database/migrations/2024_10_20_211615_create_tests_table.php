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
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('requirement_id')->nullable();
            $table->string('name');
            $table->string('type')->nullable();
            $table->tinyText("file_path")->nullable(false);
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'running', 'failed', 'passed'])->default('pending');
            $table->text('result')->nullable();
            $table->integer("progressive_id")->nullable(false)->default(0);
            $table->tinyText("testing")->nullable();
            $table->boolean("active")->nullable(false)->default(false);
            $table->boolean("approved")->nullable(false)->default(false);
            $table->foreign('requirement_id')->references('id')->on('requirements')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
