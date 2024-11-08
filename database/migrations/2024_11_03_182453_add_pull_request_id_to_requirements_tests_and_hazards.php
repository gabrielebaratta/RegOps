<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->unsignedBigInteger('pull_request_id')->after('id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('pull_request_id')->references('id')->on('pull_requests')->onDelete('cascade'); // Chiave esterna
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->unsignedBigInteger('pull_request_id')->after('id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('pull_request_id')->references('id')->on('pull_requests')->onDelete('cascade'); // Chiave esterna
        });

        Schema::table('hazards', function (Blueprint $table) {
            $table->unsignedBigInteger('pull_request_id')->after('id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('pull_request_id')->references('id')->on('pull_requests')->onDelete('cascade'); // Chiave esterna
        });
    }

    public function down()
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->dropForeign(['pull_request_id']);
            $table->dropColumn('pull_request_id');
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->dropForeign(['pull_request_id']);
            $table->dropColumn('pull_request_id');
        });

        Schema::table('hazards', function (Blueprint $table) {
            $table->dropForeign(['pull_request_id']);
            $table->dropColumn('pull_request_id');
        });
    }
};
