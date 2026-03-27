<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EntregaController extends Controller
{
    public function index(Request $request)
    {
        $query = Entrega::with('pedido.cliente')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $entregas = $query->paginate(15)->withQueryString();
        return Inertia::render('Entregas/Index', [
            'entregas' => $entregas,
            'filters'  => $request->only(['status']),
        ]);
    }

    public function create()
    {
        $pedidos = Pedido::with('cliente')
            ->where('tem_entrega', false)
            ->whereIn('status', ['pendente', 'confirmado'])
            ->get();
        return Inertia::render('Entregas/Create', [
            'pedidos'   => $pedidos,
            'pedidoId'  => request('pedido_id'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pedido_id'   => 'required|exists:pedidos,id|unique:entregas,pedido_id',
            'logradouro'  => 'required|string|max:255',
            'numero'      => 'nullable|string|max:20',
            'complemento' => 'nullable|string|max:100',
            'bairro'      => 'nullable|string|max:100',
            'cidade'      => 'required|string|max:100',
            'estado'      => 'nullable|string|size:2',
            'cep'         => 'nullable|string|max:9',
            'observacoes' => 'nullable|string',
        ]);

        $validated['status'] = 'pendente';
        Entrega::create($validated);
        Pedido::find($validated['pedido_id'])->update(['tem_entrega' => true]);

        return redirect()->route('entregas.index')->with('success', 'Entrega cadastrada com sucesso!');
    }

    public function show(Entrega $entrega)
    {
        $entrega->load('pedido.cliente');
        return Inertia::render('Entregas/Show', ['entrega' => $entrega]);
    }

    public function edit(Entrega $entrega)
    {
        $entrega->load('pedido.cliente');
        return Inertia::render('Entregas/Edit', [
            'entrega'      => $entrega,
            'statusLabels' => Entrega::statusLabels(),
        ]);
    }

    public function update(Request $request, Entrega $entrega)
    {
        $validated = $request->validate([
            'logradouro'  => 'required|string|max:255',
            'numero'      => 'nullable|string|max:20',
            'complemento' => 'nullable|string|max:100',
            'bairro'      => 'nullable|string|max:100',
            'cidade'      => 'required|string|max:100',
            'estado'      => 'nullable|string|size:2',
            'cep'         => 'nullable|string|max:9',
            'status'      => 'required|in:pendente,saiu_para_entrega,entregue',
            'data_entrega' => 'nullable|date',
            'observacoes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'entregue' && empty($validated['data_entrega'])) {
            $validated['data_entrega'] = now();
        }

        $entrega->update($validated);

        if ($validated['status'] === 'entregue') {
            $entrega->pedido->update(['status' => 'entregue']);
        }

        return redirect()->route('entregas.show', $entrega)->with('success', 'Entrega atualizada com sucesso!');
    }

    public function destroy(Entrega $entrega)
    {
        $pedidoId = $entrega->pedido_id;
        $entrega->delete();
        Pedido::find($pedidoId)->update(['tem_entrega' => false]);

        return redirect()->route('entregas.index')->with('success', 'Entrega removida com sucesso!');
    }
}
