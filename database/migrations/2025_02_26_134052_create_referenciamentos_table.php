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
     **/
    public function up()
    {
        Schema::create('referenciamentos', function (Blueprint $table) {
            $table->id();
            $table->string('referencia');
            $table->text('descricao');
            $table->decimal('preco', 10, 2);
            $table->string('datasheet'); // caminho do arquivo ou URL
            $table->unsignedBigInteger('equipamento')->nullable(false);
            $table->foreign('equipamento')->references('id')->on('equipamentos'); // Referenciando a tabela solucaos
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
        Schema::dropIfExists('referenciamentos');
    }
};


