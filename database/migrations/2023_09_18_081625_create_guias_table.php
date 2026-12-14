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
        Schema::create('guias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('colaborador')->require();
            $table->unsignedBigInteger('mes')->require();
            $table->unsignedBigInteger('ano')->require();
            $table->unsignedBigInteger('beneficiario')->require();
            $table->string('consulta')->require();
            $table->string('marcacao')->require();
            $table->string('entidade')->required();
            $table->string('email')->require();
            $table->string('localizacao')->require();
            $table->text('credencial')->require();
            $table->text('solicitacao')->require();
            $table->string('status')->require();
            $table->integer('progress')->required();
            $table->string('anexo')->required();
            $table->foreign('colaborador')->references('id')->on('users');
            $table->foreign('mes')->references('id')->on('meses');
            $table->foreign('ano')->references('id')->on('anos');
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
        Schema::dropIfExists('guias');
    }
};
