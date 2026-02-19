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
        Schema::create('produtos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nome',100);
            $table->double('preco')->nullable();
            $table->integer('estoque')->nullable();
            $table->string('categoria')->nullable();
            $table->string('codigo')->nullable();
            $table->text('descricao')->nullable();
            $table->text('modo_preparo')->nullable();
            $table->enum('disponivel', ['disponivel', 'indisponivel'])->default('disponivel');
            $table->integer('fornecedor_id')->unsigned();
            $table->integer('cliente_id')->unsigned()->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('fornecedor_id')->references('id')->on('fornecedores');
            $table->foreign('cliente_id')->references('id')->on('clientes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
