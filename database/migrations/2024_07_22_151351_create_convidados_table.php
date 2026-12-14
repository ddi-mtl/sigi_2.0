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
        Schema::create('convidados', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->nullable(false); 
            $table->string('area')->nullable(true); 
            $table->string('funcao')->nullable(false);
            $table->string('assinatura')->nullable(true);
            $table->string('local')->nullable(true);
            $table->unsignedBigInteger('reuniao')->nullable(false);
            $table->foreign('reuniao')->references('id')->on('reuniaos'); // Referenciando a tabela correta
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
        Schema::dropIfExists('convidados');
    }

};
