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
        Schema::create('solucaos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_contacto')->nullable(false);
            $table->string('empresa')->nullable(false);
            $table->string('email')->nullable(false);
            $table->string('telefone')->nullable(false);
            $table->string('tipo')->nullable(false); 
            $table->text('descricao')->nullable(false);
            $table->string('status')->nullable(false);// Nova | Pendente | Em execucao | Concluido
            $table->text('descricao_status')->nullable(false);
            $table->decimal('hectares', 10, 2);
            $table->string('proforma')->nullable(false);
            $table->unsignedBigInteger('gestor')->nullable(false);
            $table->integer('tempo_fidelizacao')->default(0); // Tempo em anos
            $table->string('modalidade_suporte')->nullable(false); // Exemplo: "2 anos", "3 anos"
            $table->foreign('gestor')->references('id')->on('users'); // Referenciando a tabela users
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
        Schema::dropIfExists('solucaos');
    }
};

