<?php

namespace App\Http\Controllers;

use App\Models\OpcaoOvo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OpcaoOvoController extends Controller
{
    public function index()
    {
        $opcoes = OpcaoOvo::orderBy('tipo')->orderBy('ordem')->get();

        return Inertia::render('OvosConfig/Index', [
            'opcoes' => $opcoes,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo'            => 'required|in:tamanho,chocolate,casca,sabor',
            'codigo'          => 'required|string|max:50',
            'label'           => 'required|string|max:100',
            'descricao'       => 'nullable|string|max:255',
            'preco_base'      => 'nullable|numeric|min:0',
            'preco_adicional' => 'nullable|numeric|min:0',
            'categoria'       => 'nullable|string|max:50',
            'icone'           => 'nullable|string|max:10',
            'ordem'           => 'nullable|integer|min:0',
        ]);

        // Garante código único no tipo
        $exists = OpcaoOvo::where('tipo', $data['tipo'])
            ->where('codigo', $data['codigo'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['codigo' => 'Já existe uma opção com este código para o tipo selecionado.']);
        }

        OpcaoOvo::create($data);

        return back()->with('success', 'Opção criada com sucesso!');
    }

    public function update(Request $request, OpcaoOvo $opcaoOvo)
    {
        $data = $request->validate([
            'label'           => 'required|string|max:100',
            'descricao'       => 'nullable|string|max:255',
            'preco_base'      => 'nullable|numeric|min:0',
            'preco_adicional' => 'nullable|numeric|min:0',
            'categoria'       => 'nullable|string|max:50',
            'icone'           => 'nullable|string|max:10',
            'ativo'           => 'nullable|boolean',
            'ordem'           => 'nullable|integer|min:0',
        ]);

        $opcaoOvo->update($data);

        return back()->with('success', 'Opção atualizada com sucesso!');
    }

    public function destroy(OpcaoOvo $opcaoOvo)
    {
        $opcaoOvo->delete();

        return back()->with('success', 'Opção removida com sucesso!');
    }
}
