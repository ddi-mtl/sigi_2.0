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
        Schema::create('participantes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('participante')->nullable(false); 
            $table->unsignedBigInteger('reuniao')->nullable(false);
            $table->string('local')->nullable(false);
            $table->enum('status', ['presente', 'ausente', 'indeterminado'])->default('indeterminado'); 
            $table->foreign('participante')->references('id')->on('users'); // Referenciando a tabela correta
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
        Schema::dropIfExists('participantes');
    }
};
