<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::withCount('pedidos')->orderBy('nome')->paginate(15)->withQueryString();
        return Inertia::render('Clientes/Index', ['clientes' => $clientes]);
    }

    public function create()
    {
        return Inertia::render('Clientes/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'        => 'required|string|max:255',
            'telefone'    => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:255',
            'observacoes' => 'nullable|string',
        ]);

        Cliente::create($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load(['pedidos.pagamentos', 'pedidos.itens', 'pedidos.entrega']);
        return Inertia::render('Clientes/Show', ['cliente' => $cliente]);
    }

    public function edit(Cliente $cliente)
    {
        return Inertia::render('Clientes/Edit', ['cliente' => $cliente]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nome'        => 'required|string|max:255',
            'telefone'    => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:255',
            'observacoes' => 'nullable|string',
        ]);

        $cliente->update($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->pedidos()->exists()) {
            return back()->with('error', 'Não é possível excluir cliente com pedidos vinculados.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente excluído com sucesso!');
    }
}

