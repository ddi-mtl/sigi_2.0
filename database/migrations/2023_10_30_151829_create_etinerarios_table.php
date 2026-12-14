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
        Schema::create('etinerarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pedido')->required();
            $table->string('rota')->required();
            $table->text('descricao');
            $table->string('status');
            $table->foreign('pedido')->references('id')->on('pedidos');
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
        Schema::dropIfExists('etinerarios');
    }
};
