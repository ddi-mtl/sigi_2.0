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
        Schema::create('interinos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('interinado')->required();
            $table->unsignedBigInteger('interino')->required();
            $table->unsignedBigInteger('direccao')->required();
            $table->unsignedBigInteger('departamento');
            $table->string('data_retorno')->required();
            $table->string('cargo_interinado')->required(); // refere-se ao cargo que vai ser interinado ou seja o cargo do interinado
            $table->text('motivo_interinacao')->required();
            $table->foreign('direccao')->references('id')->on('direccaos');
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
        Schema::dropIfExists('interinos');
    }
};
