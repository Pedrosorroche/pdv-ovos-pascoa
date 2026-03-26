<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    protected $table = 'pagamentos';

    protected $fillable = [
        'pedido_id',
        'valor',
        'tipo',
        'forma_pagamento',
        'data_pagamento',
        'observacoes',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_pagamento' => 'date',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public static function tiposLabels(): array
    {
        return [
            'entrada' => 'Entrada (Sinal)',
            'total' => 'Pagamento Total',
            'complemento' => 'Complemento',
        ];
    }

    public static function formasLabels(): array
    {
        return [
            'dinheiro' => 'Dinheiro',
            'pix' => 'PIX',
            'cartao_credito' => 'Cartão de Crédito',
            'cartao_debito' => 'Cartão de Débito',
            'transferencia' => 'Transferência',
        ];
    }
}
