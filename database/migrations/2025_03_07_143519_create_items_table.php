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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item')->nullable(false); //(suporte;instalacao & configuracao;desenvolvimento & personalização)
            $table->string('tipo_solucao')->nullable(false); // agro/infraestrutura
            $table->string('tipo_duracao')->nullable(false); // (hora,mensal,anual)
            $table->decimal('preco', 10, 2)->nullable(false);
            $table->text('descricao')->nullable(false);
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
        Schema::dropIfExists('items');
    }
};
