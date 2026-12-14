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
        Schema::create('resultados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('trimestre')->require();
            $table->unsignedBigInteger('departamento')->require();
            $table->float('comportamento')->require();
            $table->float('objectivos')->require();
            $table->float('media')->require();
            $table->text('obs')->require();
            $table->foreign('colaborador')->references('id')->on('users');
            $table->foreign('trimestre')->references('id')->on('trimestres');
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
        Schema::dropIfExists('resultados');
    }
};
