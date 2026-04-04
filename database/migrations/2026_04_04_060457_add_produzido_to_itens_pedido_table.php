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
        Schema::table('itens_pedido', function (Blueprint $table) {
            $table->boolean('produzido')->default(false)->after('subtotal');
            $table->timestamp('produzido_em')->nullable()->after('produzido');
        });
    }

    public function down(): void
    {
        Schema::table('itens_pedido', function (Blueprint $table) {
            $table->dropColumn(['produzido', 'produzido_em']);
        });
    }
};
