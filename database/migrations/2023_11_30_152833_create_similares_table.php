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
        Schema::create('similares', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demanda')->required();
            $table->string('factura_proforma');
            $table->string('status');
            $table->foreign('demanda')->references('id')->on('demandas');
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
        Schema::dropIfExists('similares');
    }
};
