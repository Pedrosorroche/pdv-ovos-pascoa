<?php

namespace Database\Seeders;

use App\Models\OpcaoOvo;
use Illuminate\Database\Seeder;

class OpcaoOvoSeeder extends Seeder
{
    public function run(): void
    {
        // --- TAMANHOS ---
        $tamanhos = [
            ['codigo' => 'P', 'label' => 'Pequeno (P)', 'descricao' => '350g', 'preco_base' => 69.00, 'icone' => '🥚', 'ordem' => 1],
            ['codigo' => 'M', 'label' => 'Médio (M)',   'descricao' => '500g', 'preco_base' => 89.00, 'icone' => '🥚', 'ordem' => 2],
        ];
        foreach ($tamanhos as $t) {
            OpcaoOvo::updateOrCreate(
                ['tipo' => 'tamanho', 'codigo' => $t['codigo']],
                array_merge($t, ['tipo' => 'tamanho'])
            );
        }

        // --- CHOCOLATES ---
        $chocolates = [
            ['codigo' => 'ao_leite',   'label' => 'Ao Leite',    'icone' => '🍫', 'ordem' => 1],
            ['codigo' => 'meio_amargo', 'label' => 'Meio Amargo', 'icone' => '🍫', 'ordem' => 2],
            ['codigo' => 'branco',     'label' => 'Branco',       'icone' => '🍫', 'ordem' => 3],
        ];
        foreach ($chocolates as $c) {
            OpcaoOvo::updateOrCreate(
                ['tipo' => 'chocolate', 'codigo' => $c['codigo']],
                array_merge($c, ['tipo' => 'chocolate'])
            );
        }

        // --- CASCAS ---
        $cascas = [
            ['codigo' => 'normal',   'label' => 'Normal',  'descricao' => 'Casca lisa tradicional', 'preco_adicional' => 0.00,  'icone' => '🟤', 'ordem' => 1],
            ['codigo' => 'trufada',  'label' => 'Trufada', 'descricao' => 'Casca com brigadeiro',   'preco_adicional' => 8.00,  'icone' => '✨', 'ordem' => 2],
        ];
        foreach ($cascas as $c) {
            OpcaoOvo::updateOrCreate(
                ['tipo' => 'casca', 'codigo' => $c['codigo']],
                array_merge($c, ['tipo' => 'casca'])
            );
        }

        // --- SABORES ---
        $sabores = [
            // Clássicos (sem adicional)
            ['codigo' => 'brigadeiro_belga', 'label' => 'Brigadeiro Belga',   'categoria' => 'Clássico', 'preco_adicional' => 0.00,  'ordem' => 1],
            ['codigo' => 'ninho',            'label' => 'Ninho',              'categoria' => 'Clássico', 'preco_adicional' => 0.00,  'ordem' => 2],
            ['codigo' => 'prestigio',        'label' => 'Prestígio',          'categoria' => 'Clássico', 'preco_adicional' => 0.00,  'ordem' => 3],
            ['codigo' => 'doce_de_leite',    'label' => 'Doce de Leite',      'categoria' => 'Clássico', 'preco_adicional' => 0.00,  'ordem' => 4],
            ['codigo' => 'pacoca',           'label' => 'Paçoca',             'categoria' => 'Clássico', 'preco_adicional' => 0.00,  'ordem' => 5],
            // Premium (+R$8)
            ['codigo' => 'brig_morango',     'label' => 'Brigadeiro c/ Morango', 'categoria' => 'Premium', 'preco_adicional' => 8.00, 'ordem' => 1],
            ['codigo' => 'brig_uva',         'label' => 'Brigadeiro c/ Uva',  'categoria' => 'Premium', 'preco_adicional' => 8.00, 'ordem' => 2],
            ['codigo' => 'ninho_morango',    'label' => 'Ninho c/ Morango',   'categoria' => 'Premium', 'preco_adicional' => 8.00, 'ordem' => 3],
            ['codigo' => 'ninho_uva',        'label' => 'Ninho c/ Uva',       'categoria' => 'Premium', 'preco_adicional' => 8.00, 'ordem' => 4],
            ['codigo' => 'nutella_ninho',    'label' => 'Nutella c/ Ninho',   'categoria' => 'Premium', 'preco_adicional' => 8.00, 'ordem' => 5],
            ['codigo' => 'kit_kat',          'label' => 'Kit Kat',            'categoria' => 'Premium', 'preco_adicional' => 8.00, 'ordem' => 6],
            // Ultra (+R$14)
            ['codigo' => 'ferrero',          'label' => 'Ferrero Rocher',     'categoria' => 'Ultra', 'preco_adicional' => 14.00, 'ordem' => 1],
            ['codigo' => 'rafaello',         'label' => 'Rafaello',           'categoria' => 'Ultra', 'preco_adicional' => 14.00, 'ordem' => 2],
            ['codigo' => 'kinder_bueno',     'label' => 'Kinder Bueno',       'categoria' => 'Ultra', 'preco_adicional' => 14.00, 'ordem' => 3],
            ['codigo' => 'pistache',         'label' => 'Pistache',           'categoria' => 'Ultra', 'preco_adicional' => 14.00, 'ordem' => 4],
        ];
        foreach ($sabores as $s) {
            OpcaoOvo::updateOrCreate(
                ['tipo' => 'sabor', 'codigo' => $s['codigo']],
                array_merge($s, ['tipo' => 'sabor'])
            );
        }
    }
}
