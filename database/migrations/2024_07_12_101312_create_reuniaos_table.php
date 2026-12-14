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
        Schema::create('reuniaos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo')->nullable(false); 
            $table->string('objectivo')->nullable(false);
            $table->unsignedBigInteger('mes')->required();
            $table->unsignedBigInteger('ano')->required();
            $table->unsignedBigInteger('departamento')->required();
            $table->unsignedBigInteger('direccao')->required();
            $table->string('data_inicio')->nullable(false);
            $table->string('data_fim')->nullable(false);
            $table->string('local')->nullable(false);
            $table->enum('nivel', ['operacional', 'estrategico', 'Outro'])->nullable(false);
            $table->string('acta')->nullable(true);
            $table->string('relatorio')->nullable(true);
            $table->string('lista')->nullable(true);
            $table->string('convidado')->nullable(true);
            $table->unsignedBigInteger('anfitreao');
            $table->foreign('anfitreao')->references('id')->on('users'); // Referenciando a tabela correta
            $table->string('status')->default('pendente')->nullable(false);
            $table->string('code')->required()->unique();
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
        Schema::dropIfExists('reuniaos');
    }
};
