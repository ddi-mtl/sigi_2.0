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
        Schema::create('direccaos', function (Blueprint $table) {
            $table->id();
            $table->string('direccao',50)->unique()->require();
            $table->string('sigla',10)->unique()->require();
            $table->string('enquadramento',250)->require();
            $table->unsignedBigInteger('director');
            $table->string('avatar',100)->required();
            $table->foreign('director')->references('id')->on('users');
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
        Schema::dropIfExists('direccaos');
    }
};
