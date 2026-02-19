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
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->increments('id');
            $table->softDeletes();
            $table->string('nome',100);
            $table->string('cpf', 11)->unique();
            $table->string('phone', 20)->nullable();
            $table->integer('cargo_id')->unsigned();
            $table->string('email')->nullable();
            $table->enum('status', ['ativo', 'inativo', 'licenca'])->default('ativo');
            $table->double('salario')->nullable();
            $table->date('admissao')->nullable();
            $table->date('demissao')->nullable();
            $table->timestamps();

            $table->foreign('cargo_id')->references('id')->on('cargos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
