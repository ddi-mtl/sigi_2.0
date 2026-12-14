<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Linhas das folhas operacionais (02 a 12 do Multitel_SIMCG.xlsx).
 * As colunas de cada folha estão definidas em App\Support\RelatorioFolhas;
 * aqui os valores guardam-se em JSON para não criar 11 tabelas diferentes.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::create('relatorio_folha_linhas', function (Blueprint $table) {
            $table->id();
            $table->string('folha', 40);
            $table->date('data')->nullable();          // data principal da linha (para filtros)
            $table->longText('valores');                // JSON com as colunas da folha
            $table->unsignedBigInteger('criado_por')->nullable();
            $table->unsignedBigInteger('actualizado_por')->nullable();
            $table->timestamps();
            $table->softDeletes();                      // apagar não perde o histórico
            $table->index(['folha', 'data']);
            $table->foreign('criado_por')->references('id')->on('users')->nullOnDelete();
            $table->foreign('actualizado_por')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('relatorio_folha_linhas');
    }
};
