<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'cliente_nome',
        'cliente_telefone',
        'valor_total',
        'desconto',
        'status',
        'tem_entrega',
        'observacoes',
    ];

    protected $casts = [
        'tem_entrega' => 'boolean',
        'valor_total' => 'decimal:2',
        'desconto'    => 'decimal:2',
    ];

    protected $appends = ['valor_final', 'saldo', 'total_pago'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function itens()
    {
        return $this->hasMany(ItemPedido::class, 'pedido_id');
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'pedido_id');
    }

    public function entrega()
    {
        return $this->hasOne(Entrega::class, 'pedido_id');
    }

    public function getTotalPagoAttribute()
    {
        return $this->pagamentos->sum('valor');
    }

    public function getValorFinalAttribute()
    {
        return $this->valor_total - ($this->desconto ?? 0);
    }

    public function getSaldoAttribute()
    {
        return $this->valor_final - $this->total_pago;
    }

    public function getStatusPagamentoAttribute()
    {
        $totalPago = $this->total_pago;
        if ($totalPago <= 0) return 'sem_pagamento';
        if ($totalPago >= $this->valor_final) return 'pago_total';
        return 'entrada_parcial';
    }
}
