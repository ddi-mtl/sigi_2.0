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
     **/
    public function up()
    {
        Schema::create('automacaos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('processo')->nullable(false);
            $table->string('tipo')->nullable(false);
            $table->timestamp('ultima_accao')->nullable(); // Adiciona o campo last_action_time 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     **/
    public function down()
    {
        Schema::dropIfExists('automacaos');
    }
};
