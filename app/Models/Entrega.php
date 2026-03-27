<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $table = 'entregas';

    protected $fillable = [
        'pedido_id',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'status',
        'data_entrega',
        'observacoes',
    ];

    protected $casts = [
        'data_entrega' => 'datetime',
    ];

    protected $appends = ['endereco_completo'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function getEnderecoCompletoAttribute(): string
    {
        $partes = array_filter([
            $this->logradouro,
            $this->numero,
            $this->complemento,
            $this->bairro,
            $this->cidade . ' - ' . $this->estado,
            $this->cep,
        ]);
        return implode(', ', $partes);
    }

    public static function statusLabels(): array
    {
        return [
            'pendente' => 'Pendente',
            'saiu_para_entrega' => 'Saiu para Entrega',
            'entregue' => 'Entregue',
        ];
    }
}
