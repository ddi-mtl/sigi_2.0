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
        Schema::create('meus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->required();
            $table->unsignedBigInteger('departamento')->required();
            $table->unsignedBigInteger('direccao')->required();
            $table->string('funcao',100)->required();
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
        Schema::dropIfExists('meus');
    }
};
