<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opcoes_ovo', function (Blueprint $table) {
            $table->id();
            // tipo: tamanho | chocolate | casca | sabor
            $table->string('tipo', 20);
            $table->string('codigo', 50);
            $table->string('label', 100);
            $table->string('descricao', 255)->nullable();
            // Para tamanhos: preco_base é o preço principal
            $table->decimal('preco_base', 10, 2)->default(0);
            // Para cascas e sabores: preco_adicional é o acréscimo
            $table->decimal('preco_adicional', 10, 2)->default(0);
            // Para sabores: categoria (classico, premium, ultra, etc.)
            $table->string('categoria', 50)->nullable();
            $table->string('icone', 10)->nullable();
            $table->boolean('ativo')->default(true);
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();

            $table->unique(['tipo', 'codigo']);
            $table->index(['tipo', 'ativo', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opcoes_ovo');
    }
};
