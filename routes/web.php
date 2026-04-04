<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\OpcaoOvoController;
use App\Http\Controllers\ProducaoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clientes', ClienteController::class);
    Route::get('pedidos/{pedido}/pdf', [PedidoController::class, 'pdf'])->name('pedidos.pdf');
    Route::get('pedidos/{pedido}/pdf-whatsapp', [PedidoController::class, 'pdfWhatsapp'])->name('pedidos.pdf-whatsapp');
    Route::resource('pedidos', PedidoController::class);
    Route::resource('pagamentos', PagamentoController::class);
    Route::resource('entregas', EntregaController::class);

    Route::resource('ovos-config', OpcaoOvoController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameter('ovos-config', 'opcaoOvo');

    Route::get('/producao', [ProducaoController::class, 'index'])->name('producao.index');
    Route::patch('/producao/item/{item}', [ProducaoController::class, 'toggleItem'])->name('producao.toggle-item');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
