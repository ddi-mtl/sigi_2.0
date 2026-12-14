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
        Schema::create('peticaos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitante')->required();
            $table->string('peticao')->required();
            $table->string('descricao')->required();
            $table->string('tipo')->required();
            $table->string('nivel')->required();
            $table->string('area')->required();
            $table->unsignedBigInteger('mes')->required();
            $table->unsignedBigInteger('ano')->required();
            $table->unsignedBigInteger('direccao')->required();
            $table->unsignedBigInteger('departamento')->required();
            $table->unsignedBigInteger('responsavel')->required();
            $table->string('director')->required();
            $table->string('cto')->required();
            $table->string('ceo')->required();
            $table->integer('progress')->required();
            $table->string('status')->required();
            $table->string('actual')->required();
            $table->string('data_up')->required();
            $table->foreign('solicitante')->references('id')->on('users');
            $table->foreign('direccao')->references('id')->on('direccaos');
            $table->foreign('departamento')->references('id')->on('departamentos');
            $table->foreign('mes')->references('id')->on('meses');
            $table->foreign('ano')->references('id')->on('anos');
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
        Schema::dropIfExists('peticaos');
    }
};
