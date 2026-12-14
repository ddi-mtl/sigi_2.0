<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo Relatório (acompanhamento diário / SIMCG).
 * Todas as tabelas têm o prefixo "relatorio_" para não tocar nas tabelas existentes.
 */
return new class extends Migration
{
    public function up()
    {
        // Áreas de responsabilidade (DAF, DOM, DCH, GGA, ...)
        Schema::create('relatorio_areas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nome', 150);
            // Ligação opcional à estrutura existente: o director da direcção e o
            // coordenador/chefe do departamento passam a ser responsáveis automaticamente.
            $table->unsignedBigInteger('direccao_id')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Dicionário de indicadores (folha "14 Configuração")
        Schema::create('relatorio_indicadores', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->foreignId('area_id')->constrained('relatorio_areas');
            $table->string('indicador', 200);
            $table->string('periodo', 50)->nullable();
            $table->string('unidade', 20)->nullable();
            $table->decimal('meta', 20, 4)->nullable();
            $table->enum('sentido', ['>=', '<='])->default('>=');
            $table->string('observacao', 255)->nullable();
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Quem é responsável por que área, e acessos globais (aprovador GGA, consulta)
        Schema::create('relatorio_membros', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreignId('area_id')->nullable()->constrained('relatorio_areas')->cascadeOnDelete();
            $table->enum('papel', ['responsavel', 'aprovador', 'consulta']);
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->unique(['user_id', 'area_id', 'papel']);
        });

        // Registo diário: uma linha por indicador e data (folha "13 Histórico")
        Schema::create('relatorio_registos', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->foreignId('indicador_id')->constrained('relatorio_indicadores');
            $table->decimal('meta', 20, 4)->nullable();      // meta em vigor no momento do registo
            $table->decimal('realizado', 20, 4)->nullable();
            $table->string('fonte', 150)->nullable();
            $table->text('nota')->nullable();
            $table->string('evidencia', 255)->nullable();     // caminho em storage/app (privado)
            $table->string('evidencia_nome', 255)->nullable();
            $table->enum('estado', ['rascunho', 'submetido', 'validado', 'devolvido'])->default('rascunho');
            $table->unsignedBigInteger('responsavel_id')->nullable();
            $table->timestamp('submetido_em')->nullable();
            $table->unsignedBigInteger('validado_por')->nullable();
            $table->timestamp('validado_em')->nullable();
            $table->string('comentario_validacao', 500)->nullable();
            $table->timestamps();

            $table->unique(['data', 'indicador_id']);
            $table->index(['data', 'estado']);
            $table->foreign('responsavel_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('validado_por')->references('id')->on('users')->nullOnDelete();
        });

        // Fecho diário: depois de fechado, o dia fica bloqueado e o resultado congelado
        Schema::create('relatorio_fechos', function (Blueprint $table) {
            $table->id();
            $table->date('data')->unique();
            $table->unsignedBigInteger('fechado_por')->nullable();
            $table->timestamp('fechado_em')->nullable();
            $table->longText('snapshot')->nullable(); // JSON com o dashboard no momento do fecho
            $table->timestamps();
            $table->foreign('fechado_por')->references('id')->on('users')->nullOnDelete();
        });

        // Rastreabilidade: quem mudou o quê e quando (só se acrescentam linhas)
        Schema::create('relatorio_auditoria', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('accao', 40);
            $table->string('entidade', 40);
            $table->unsignedBigInteger('entidade_id')->nullable();
            $table->date('data_ref')->nullable();
            $table->longText('antes')->nullable();
            $table->longText('depois')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['entidade', 'entidade_id']);
            $table->index('data_ref');
        });
    }

    public function down()
    {
        Schema::dropIfExists('relatorio_auditoria');
        Schema::dropIfExists('relatorio_fechos');
        Schema::dropIfExists('relatorio_registos');
        Schema::dropIfExists('relatorio_membros');
        Schema::dropIfExists('relatorio_indicadores');
        Schema::dropIfExists('relatorio_areas');
    }
};
