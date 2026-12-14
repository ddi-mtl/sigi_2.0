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
        Schema::create('reuniao_evidencias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo')->nullable(false); 
            $table->string('tipo_anexo')->require();
            $table->unsignedBigInteger('reuniao')->nullable(false); 
            $table->string('anexo')->nullable(false);
            $table->unsignedBigInteger('elaborado')->nullable(false); 
            $table->foreign('reuniao')->references('id')->on('reuniaos'); // Referenciando a tabela correta
            $table->foreign('elaborado')->references('id')->on('users'); // Referenciando a tabela correta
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
        Schema::dropIfExists('reuniao_evidencias');
    }
};
