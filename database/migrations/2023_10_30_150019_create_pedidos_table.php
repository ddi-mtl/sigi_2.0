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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitante')->required();
            $table->unsignedBigInteger('viatura')->required();
            $table->string('partida')->required();
            $table->string('chegada')->required();
            $table->unsignedBigInteger('motorista')->required();
            $table->string('tipo_pedido')->required();
            $table->unsignedBigInteger('ano')->required();
            $table->unsignedBigInteger('mes')->required();
            $table->unsignedBigInteger('direccao')->required();
            $table->unsignedBigInteger('departamento')->required();
            $table->integer('progress');
            $table->string('status')->required();
            $table->foreign('ano')->references('id')->on('anos');
            $table->foreign('mes')->references('id')->on('meses');
            $table->foreign('solicitante')->references('id')->on('users');
            $table->foreign('direccao')->references('id')->on('direccaos');
            $table->foreign('departamento')->references('id')->on('departamentos');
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
        Schema::dropIfExists('pedidos');
    }
};
