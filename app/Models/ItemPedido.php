<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedido extends Model
{
    protected $table = 'itens_pedido';

    protected $fillable = [
        'pedido_id',
        'produto_id',
        'tamanho',
        'tipo_chocolate',
        'tipo_casca',
        'sabor_recheio',
        'quantidade',
        'preco_unitario',
        'subtotal',
        'produzido',
        'produzido_em',
    ];

    public function getDescricaoAttribute(): string
    {
        $tamanhos = ['P' => 'Pequeno (P)', 'M' => 'Médio (M)'];
        $chocolates = ['ao_leite' => 'Ao Leite', 'meio_amargo' => 'Meio Amargo', 'branco' => 'Branco'];
        $cascas = ['normal' => 'Normal', 'trufada' => 'Trufada'];

        $parts = [];
        $parts[] = 'Ovo ' . ($tamanhos[$this->tamanho] ?? $this->tamanho);
        $parts[] = $chocolates[$this->tipo_chocolate] ?? $this->tipo_chocolate;
        $parts[] = 'Casca ' . ($cascas[$this->tipo_casca] ?? $this->tipo_casca);
        if ($this->sabor_recheio) {
            $parts[] = $this->sabor_recheio;
        }

        return implode(' · ', $parts);
    }

    protected $casts = [
        'preco_unitario' => 'decimal:2',
        'subtotal'       => 'decimal:2',
        'produzido'      => 'boolean',
        'produzido_em'   => 'datetime',
    ];

    protected $appends = ['descricao'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }


}
