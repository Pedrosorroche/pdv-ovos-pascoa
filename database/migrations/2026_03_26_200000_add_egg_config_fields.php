<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('cliente_nome')->nullable()->after('id');
            $table->string('cliente_telefone', 20)->nullable()->after('cliente_nome');
        });

        Schema::table('itens_pedido', function (Blueprint $table) {
            $table->dropForeign(['produto_id']);
        });

        Schema::table('itens_pedido', function (Blueprint $table) {
            $table->unsignedBigInteger('produto_id')->nullable()->change();
            $table->string('tamanho', 1)->nullable()->after('produto_id');
            $table->string('tipo_chocolate', 20)->nullable()->after('tamanho');
            $table->string('tipo_casca', 20)->nullable()->after('tipo_chocolate');
            $table->string('sabor_recheio', 100)->nullable()->after('tipo_casca');
        });
    }

    public function down(): void
    {
        Schema::table('itens_pedido', function (Blueprint $table) {
            $table->dropColumn(['tamanho', 'tipo_chocolate', 'tipo_casca', 'sabor_recheio']);
            $table->unsignedBigInteger('produto_id')->nullable(false)->change();
            $table->foreign('produto_id')->references('id')->on('produtos')->onDelete('restrict');
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['cliente_nome', 'cliente_telefone']);
        });
    }
};
