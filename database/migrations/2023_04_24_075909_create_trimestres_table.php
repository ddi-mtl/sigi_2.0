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
        Schema::create('trimestres', function (Blueprint $table) {
            $table->id();
            $table->integer('ano');
            $table->integer('trimestre');
            $table->string('status');
            $table->unsignedBigInteger('supervisor')->nullable(true);
            $table->integer('comportamento')->default(0);
            $table->integer('objectivo')->default(0);
            $table->string('inicio');
            $table->string('fim');
            $table->string('missao');
            $table->string('visao');
            $table->string('valores');
            $table->string('orientacao');
            $table->integer('configuracao');
            $table->text('introducao');
            $table->foreign('supervisor')->references('id')->on('users');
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
        Schema::dropIfExists('trimestres');
    }
};
