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
        Schema::create('indicadors', function (Blueprint $table) {
            $table->id();
            $table->text('indicador')->required()->unique();
            $table->string('ano',100)->required();
            $table->unsignedBigInteger('departamento')->required();
            $table->unsignedBigInteger('direccao')->required();
            $table->string('status',100)->required();
            $table->string('tipo')->required();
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
        Schema::dropIfExists('indicadors');
    }
};
