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
        Schema::create('recurso_salas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sala')->nullable(false); 
            $table->string('recurso')->nullable(false);
             $table->foreign('sala')->references('id')->on('salas'); // Referenciando a tabela correta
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
        Schema::dropIfExists('recurso_salas');
    }
};
