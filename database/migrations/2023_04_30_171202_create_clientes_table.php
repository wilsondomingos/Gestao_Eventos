<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome_cliente');
            $table->string('email_cliente')->unique()->nullable();
            $table->string('telefone_cliente')->nullable();
            $table->string('nacionalidade_cliente')->nullable();
            $table->string('estado_civil_cliente')->nullable();
            $table->string('Profissao_cliente')->nullable();
            $table->string('bi_cliente',100)->nullable();
            $table->unsignedBigInteger('endereco_cliente_id'); 
            $table->foreign('endereco_cliente_id')->references('id')->on('endereco_clientes')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('clientes');
    }
}
