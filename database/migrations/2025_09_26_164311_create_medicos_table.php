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
        Schema::create('medicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo',45);
            $table->string('especialidade',45);
            $table->string('registro_profissional',45);
            $table->date('data_nascimento',);
            $table->string('cpf',45);
            $table->string('email',45);
            $table->string('telefone',45);
            $table->string('horarios',);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
