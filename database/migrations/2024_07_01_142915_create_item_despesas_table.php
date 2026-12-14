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
        Schema::create('item_despesas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('despesa');
            $table->string('descricao')->required();
            $table->decimal('valor', 15, 2)->required();
            $table->string('factura')->required();
            $table->string('evidencia')->required();
            $table->foreign('despesa')->references('id')->on('despesas'); // Referenciando a tabela correta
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
        Schema::dropIfExists('item_despesas');
    }
};
