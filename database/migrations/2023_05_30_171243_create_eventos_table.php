<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();

            $table->date('data_aluguer');
            $table->time('hora_aluguer');
            $table->date('data_entrega')->nullable();
            $table->time('hora_entrega')->nullable();
            $table->string('descricao')->nullable();
            $table->integer('estado');
            $table->float('primeira_parcela');
            $table->integer('quantidade_de_crianca')->nullable();
            $table->string('nome_contemplado')->nullable();
            $table->string('tema_evento')->nullable();
            $table->float('segunda_parcela')->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
           
            $table->unsignedBigInteger('cliente_id')->nullable(); 
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedBigInteger('tipo_id')->nullable(); 
            $table->foreign('tipo_id')->references('id')->on('tipos')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedBigInteger('endereco_id')->nullable(); 
            $table->foreign('endereco_id')->references('id')->on('enderecos')->onDelete('cascade')->onUpdate('cascade');


            $table->unsignedBigInteger('pacote_id')->references('id')->on('pacotes')->nullable();
             $table->unsignedBigInteger('item_id')->references('id')->on('items')->nullable();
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
        Schema::dropIfExists('eventos');
    }
}
