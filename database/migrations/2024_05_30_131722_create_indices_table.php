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
        Schema::create('indices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('indicador');
            $table->string('meta');
            $table->string('realizado')->default('0'); // Usando decimal para valores numéricos com 2 casas decimais
            $table->string('desvio')->default('0'); // Usando decimal para valores numéricos com 2 casas decimais
            $table->date('data'); // Usando tipo de dado date para data
            $table->string('status', 100);
            $table->foreign('indicador')->references('id')->on('indicadors'); // Referenciando a tabela correta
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
        Schema::dropIfExists('indices');
    }
};
