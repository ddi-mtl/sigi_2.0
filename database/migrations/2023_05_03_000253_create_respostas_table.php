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
        Schema::create('respostas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('trimestre')->require();
            $table->unsignedBigInteger('aspecto')->require();
            $table->integer('nota')->require();
            $table->foreign('colaborador')->references('id')->on('users');
            $table->foreign('trimestre')->references('id')->on('trimestres');
            $table->foreign('aspecto')->references('id')->on('aspectos');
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
        Schema::dropIfExists('respostas');
    }
};
