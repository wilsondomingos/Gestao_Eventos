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
            $table->string('email_cliente')->unique();
            $table->string('telefone_cliente');
            $table->string('nacionalidade_cliente');
            $table->string('estado_civil_cliente');
            $table->string('Profissao_cliente');
            $table->string('bi_cliente',100)->unique();
            $table->unsignedBigInteger('endereco_cliente_id')->nullable(); 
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
