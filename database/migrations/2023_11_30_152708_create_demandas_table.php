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
        Schema::create('demandas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('peticao')->required();
            $table->string('designacao')->required();
            $table->string('grupo')->required();
            $table->float('preco_unitario')->required();
            $table->integer('quantidade')->required();
            $table->text('justificacao')->required();
            $table->string('fornecedor')->required();
            $table->string('nif_fornecedor')->required();
            $table->string('factura_proforma');
            $table->text('fundamentacao')->required();
            $table->string('status');
            $table->foreign('peticao')->references('id')->on('peticaos');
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
        Schema::dropIfExists('demandas');
    }
};
