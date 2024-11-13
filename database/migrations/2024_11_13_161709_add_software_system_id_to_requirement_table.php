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
        Schema::table('requirements', function (Blueprint $table) {
            $table->unsignedBigInteger('software_system_id')->nullable(); // Aggiungi la colonna per la chiave esterna
            $table->foreign('software_system_id')->references('id')->on('software_systems')->onDelete('cascade'); // Chiave esterna
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->dropForeign(['software_system_id']);
            $table->dropColumn('software_system_id');
        });
    }
};
