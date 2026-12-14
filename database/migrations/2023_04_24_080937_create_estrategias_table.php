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
        Schema::create('estrategias', function (Blueprint $table) {
            $table->id();
            $table->string('ano');
            $table->unsignedBigInteger('trimestre')->nullable(true);
            $table->text('estrategia',250)->unique();
            $table->string('status');
            $table->unsignedBigInteger('supervisor');
            $table->foreign('trimestre')->references('id')->on('trimestres');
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
        Schema::dropIfExists('estrategias');
    }
};
