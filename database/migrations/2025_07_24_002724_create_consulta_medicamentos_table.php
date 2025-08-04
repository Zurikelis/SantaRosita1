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
        Schema::create('consulta_medicamentos', function (Blueprint $table) {
            $table->id('id_consulta_medicamento');
            $table->unsignedBigInteger('id_consulta');
            $table->unsignedBigInteger('id_medicamento');
            $table->integer('quantity');
            $table->foreign('id_consulta')->references('id_consulta')->on('consultas')->onDelete('cascade');
            $table->foreign('id_medicamento')->references('id_medicamento')->on('medicamentos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consulta_medicamentos');
    }
};
