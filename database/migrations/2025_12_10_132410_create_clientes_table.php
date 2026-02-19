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
        Schema::create('clientes', function (Blueprint $table) {
            $table->increments('id');
            $table->softDeletes();
            $table->string('nome',100);
            $table->string('email',50)->nullable();
            $table->string('phone',20)->nullable();
            $table->string('address',100)->nullable();
            $table->string('photo',100)->nullable();
            $table->date('data_nasc')->nullable();
            $table->date('prospeccao')->nullable();
            $table->string('cpf', 14)->unique();
            $table->text('observacao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
