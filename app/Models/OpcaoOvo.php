<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpcaoOvo extends Model
{
    protected $table = 'opcoes_ovo';

    protected $fillable = [
        'tipo',
        'codigo',
        'label',
        'descricao',
        'preco_base',
        'preco_adicional',
        'categoria',
        'icone',
        'ativo',
        'ordem',
    ];

    protected $casts = [
        'preco_base'      => 'decimal:2',
        'preco_adicional' => 'decimal:2',
        'ativo'           => 'boolean',
    ];

    // Retorna opções agrupadas por tipo e categoria (para o configurador de pedidos)
    public static function paraConfigurador(): array
    {
        $opcoes = static::where('ativo', true)->orderBy('ordem')->get();

        $tamanhos  = $opcoes->where('tipo', 'tamanho')->values();
        $chocolates = $opcoes->where('tipo', 'chocolate')->values();
        $cascas    = $opcoes->where('tipo', 'casca')->values();

        // Sabores agrupados por categoria
        $saboresRaw = $opcoes->where('tipo', 'sabor');
        $sabores = [];
        foreach ($saboresRaw as $s) {
            $cat = $s->categoria ?? 'classico';
            if (!isset($sabores[$cat])) {
                $sabores[$cat] = [
                    'label'     => ucfirst($cat),
                    'adicional' => (float) $s->preco_adicional,
                    'itens'     => [],
                ];
            }
            $sabores[$cat]['itens'][] = $s->label;
        }

        return compact('tamanhos', 'chocolates', 'cascas', 'sabores');
    }
}
