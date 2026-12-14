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
        Schema::create('equips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solucao')->nullable(false);
            $table->unsignedBigInteger('equipamento')->nullable(false);
            $table->integer('unidade');
            $table->integer('margem_lucro'); // caminho do arquivo ou URL
            $table->text('descricao');
            $table->foreign('solucao')->references('id')->on('solucaos'); // Referenciando a tabela solucaos
            $table->foreign('equipamento')->references('id')->on('referenciamentos'); // Referenciando a tabela solucaos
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
        Schema::dropIfExists('equips');
    }
};
