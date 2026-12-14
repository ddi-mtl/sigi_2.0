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
        Schema::create('implementacaos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solucao')->nullable(false);
            $table->unsignedBigInteger('item')->nullable(false);
            $table->integer('duracao');
            $table->decimal('total', 10, 2);
            $table->foreign('solucao')->references('id')->on('solucaos'); // Referenciando a tabela solucaos
            $table->foreign('item')->references('id')->on('items'); // Referenciando a tabela solucaos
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
        Schema::dropIfExists('implementacaos');
    }
};
