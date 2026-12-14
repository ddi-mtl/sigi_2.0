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
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('objectivo')->require();
            $table->text('tarefa')->required()->nullable(false);
            $table->unsignedBigInteger('trimestre')->require();
            $table->integer('peso')->required();
            $table->integer('execucao')->default(0);
            $table->foreign('colaborador')->references('id')->on('users');
            $table->foreign('objectivo')->references('id')->on('objectivos');
            $table->foreign('trimestre')->references('id')->on('trimestres');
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
        Schema::dropIfExists('tarefas');
    }
};
