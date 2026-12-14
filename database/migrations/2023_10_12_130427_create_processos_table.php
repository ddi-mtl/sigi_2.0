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
        Schema::create('processos', function (Blueprint $table) {
            $table->id();
            $table->string('anexo')->required()->unique();
            $table->string('titulo')->required()->unique();
            $table->unsignedBigInteger('direccao')->require();
            $table->string('elaboracao')->require();
            $table->string('verificacao')->require();
            $table->string('aprovacao')->require();
            $table->integer('progress')->require();
            $table->string('status');
            $table->integer('revisao')->require();
            $table->string('orientation')->require();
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
        Schema::dropIfExists('processos');
    }
};
