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
        Schema::create('systems', function (Blueprint $table) {
            $table->id();
            $table->mediumText("software_safety_classification")->charset("utf8mb4")->collation("utf8mb4_general_ci");
            $table->mediumText("measuring_function")->charset("utf8mb4")->collation("utf8mb4_general_ci");
            $table->mediumText("combination_with_other_products")->charset("utf8mb4")->collation("utf8mb4_general_ci");
            $table->mediumText("product_lifetime")->charset("utf8mb4")->collation("utf8mb4_general_ci");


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
        Schema::dropIfExists('systems');
    }
};
