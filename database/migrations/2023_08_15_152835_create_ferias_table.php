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
        Schema::create('ferias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->integer('ano')->require();
            $table->string('inicio')->require();
            $table->string('fim')->require();
            $table->integer('progress')->define(20);
            $table->string('status')->require();
            $table->text('motivo')->require();
            $table->foreign('colaborador')->references('id')->on('users');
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
        Schema::dropIfExists('ferias');
    }
};
