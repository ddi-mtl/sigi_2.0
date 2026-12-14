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
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->string('recibo')->require()->unique();
            $table->unsignedBigInteger('ano')->require();
            $table->unsignedBigInteger('mes')->require();
            $table->string('status')->require();
            $table->foreign('colaborador')->references('id')->on('users');
            $table->foreign('ano')->references('id')->on('anos');
            $table->foreign('mes')->references('id')->on('meses');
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
        Schema::dropIfExists('recibos');
    }
};
