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
        Schema::create('despesas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador');
            $table->unsignedBigInteger('departamento');
            $table->unsignedBigInteger('mes');
            $table->unsignedBigInteger('ano');  
            $table->text('motivo',250)->required();
            $table->string('tipo')->required();
            $table->integer('progress');
            $table->string('status');
            $table->foreign('colaborador')->references('id')->on('users'); // Referenciando a tabela correta
            $table->foreign('departamento')->references('id')->on('departamentos'); // Referenciando a tabela correta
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
        Schema::dropIfExists('despesas');
    }
};
