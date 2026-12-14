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
        Schema::create('remanescentes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('ano')->require();
            $table->integer('dias')->require();
            $table->integer('horas')->require();
            $table->foreign('colaborador')->references('id')->on('users');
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
        Schema::dropIfExists('remanescentes');
    }
};
