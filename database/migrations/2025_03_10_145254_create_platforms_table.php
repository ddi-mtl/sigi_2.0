<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('platforms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solucao')->nullable(false);
            $table->unsignedBigInteger('plataforma')->nullable(false);
            $table->integer('fidelizacao');
            $table->decimal('total', 10, 2);
            $table->foreign('solucao')->references('id')->on('solucaos'); // Referenciando a tabela solucaos
            $table->foreign('plataforma')->references('id')->on('plataformas'); // Referenciando a tabela plataformas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('platforms');
    }
};
