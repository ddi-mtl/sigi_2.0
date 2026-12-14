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
        Schema::create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->string('departamento',50)->unique()->require();
            $table->string('sigla',10)->unique()->require();
            $table->integer('direccao')->default(0)->nullable(true);
            $table->unsignedBigInteger('coordenador')->nullable(true)->default(0);
            $table->unsignedBigInteger('chefe')->nullable(true)->default(0);
            $table->string('avatar',100)->required();
            $table->foreign('coordenador')->references('id')->on('users');
            $table->foreign('chefe')->references('id')->on('users');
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
        Schema::dropIfExists('departamentos');
    }
};
