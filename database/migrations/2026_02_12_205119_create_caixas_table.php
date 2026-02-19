<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('caixas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('cliente_id')->unsigned()->nullable();
            $table->string('telefone')->nullable();
            $table->integer('produto_id')->unsigned();
            $table->string('cliente_nome')->nullable();
            $table->integer('quantidade');
            $table->enum('tipo_consumo', ['No Local', 'Entrega']);
            $table->enum('forma_pagamento', ['Dinheiro', 'Débito', 'Crédito', 'Pix', 'Boleto']);
            $table->decimal('total_valor', 8, 2);
            $table->text('observacao')->nullable();
            $table->date('data_venda')->nullable();
            $table->date('data_entrega')->nullable();
            $table->enum('status', ['preparando', 'concluido', 'cancelado'])->default('preparando');
            $table->softDeletes();

            $table->timestamps();

            $table->foreign('cliente_id')->references('id')->on('clientes');
            $table->foreign('produto_id')->references('id')->on('produtos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caixas');
    }
};
