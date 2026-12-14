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
        Schema::create('provas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('trimestre')->require();
            $table->string('status')->require();
            $table->float('nota')->required();
            $table->foreign('colaborador')->references('id')->on('users');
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
        Schema::dropIfExists('provas');
    }
};
