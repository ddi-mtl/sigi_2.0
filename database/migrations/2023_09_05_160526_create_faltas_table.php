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
        Schema::create('faltas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('mes')->require();
            $table->unsignedBigInteger('ano')->require();
            $table->string('inicio')->require();
            $table->string('fim')->require();
            $table->text('motivo')->require();
            $table->text('efeito')->require();
            $table->integer('progress')->required();
            $table->string('status')->require();
            $table->foreign('colaborador')->references('id')->on('users');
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
        Schema::dropIfExists('faltas');
    }
};
