<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVersionIdToRequirementsTestsAndHazards extends Migration
{
    public function up()
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->unsignedBigInteger('version_id')->after('id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('version_id')->references('id')->on('versions')->onDelete('cascade'); // Chiave esterna
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->unsignedBigInteger('version_id')->after('id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('version_id')->references('id')->on('versions')->onDelete('cascade'); // Chiave esterna
        });

        Schema::table('hazards', function (Blueprint $table) {
            $table->unsignedBigInteger('version_id')->after('id'); // Aggiungi la colonna per la chiave esterna
            $table->foreign('version_id')->references('id')->on('versions')->onDelete('cascade'); // Chiave esterna
        });
    }

    public function down()
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->dropForeign(['version_id']);
            $table->dropColumn('version_id');
        });

        Schema::table('tests', function (Blueprint $table) {
            $table->dropForeign(['version_id']);
            $table->dropColumn('version_id');
        });

        Schema::table('hazards', function (Blueprint $table) {
            $table->dropForeign(['version_id']);
            $table->dropColumn('version_id');
        });
    }
}
