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
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('evento')->nullable(false);
            $table->unsignedBigInteger('reuniao')->nullable(false);
            $table->unsignedBigInteger('sala')->nullable(false); 
            $table->foreign('sala')->references('id')->on('salas'); // Referenciando a tabela correta
            $table->foreign('reuniao')->references('id')->on('reuniaos'); // Referenciando a tabela correta
            $table->string('status')->default(true); // Status do evento, true para ativo, false para inativo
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
        Schema::dropIfExists('eventos');
    }
};
