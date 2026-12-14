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
        Schema::create('objectivos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trimestre')->require();
            $table->unsignedBigInteger('direccao')->require();
            $table->unsignedBigInteger('departamento')->require();
            $table->unsignedBigInteger('estrategia')->require();
            $table->string('objectivo',250)->required();
            $table->string('estado',100)->required();
            $table->string('padrao',250)->required();
            $table->string('prazo',50)->required();
            $table->string('indicador',250)->required();
            $table->foreign('trimestre')->references('id')->on('trimestres');
            $table->foreign('direccao')->references('id')->on('direccaos');
            $table->foreign('estrategia')->references('id')->on('estrategias');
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
        Schema::dropIfExists('objectivos');
    }
};
