<template>
  <AppLayout>
    <!-- Cabeçalho -->
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Pedido #{{ pedido.id }}</h2>
        <p class="text-muted mb-0 small">{{ pedido.cliente_nome }} · {{ dtBr(pedido.created_at) }}</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a :href="route('pedidos.pdf-whatsapp', pedido.id)"
           class="btn btn-success rounded-pill px-3"
           target="_blank"
           rel="noopener noreferrer">
          <i class="bi bi-whatsapp me-1"></i> Resumo para WhatsApp
        </a>
        <a :href="route('pedidos.pdf', pedido.id)"
           class="btn btn-outline-secondary rounded-pill px-3"
           target="_blank"
           rel="noopener noreferrer">
          <i class="bi bi-file-earmark-pdf me-1"></i> Proposta Completa
        </a>
        <Link :href="route('pagamentos.create', { pedido_id: pedido.id })"
              class="btn btn-success rounded-pill px-3">
          <i class="bi bi-cash-coin me-1"></i> Registrar Pagamento
        </Link>
        <Link :href="route('pedidos.edit', pedido.id)" class="btn btn-outline-secondary rounded-pill px-3">
          <i class="bi bi-pencil me-1"></i> Editar
        </Link>
        <Link :href="route('pedidos.index')" class="btn btn-outline-secondary rounded-pill px-3">
          <i class="bi bi-arrow-left me-1"></i> Voltar
        </Link>
      </div>
    </div>

    <div class="row g-4">
      <!-- Coluna esquerda -->
      <div class="col-lg-8">

        <!-- Itens do pedido -->
        <div class="card mb-4">
          <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-basket me-2" style="color:var(--primary)"></i>Itens do Pedido</h6></div>
          <div class="card-body p-0">
            <table class="table align-middle mb-0">
              <thead style="background:#f9fafb">
                <tr>
                  <th class="px-4 py-2 small">Ovo</th>
                  <th class="py-2 small">Chocolate</th>
                  <th class="py-2 small">Casca</th>
                  <th class="py-2 small">Sabor</th>
                  <th class="py-2 small text-center">Qtd</th>
                  <th class="py-2 small text-end">Unit.</th>
                  <th class="py-2 small text-end px-4">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in pedido.itens" :key="item.id">
                  <td class="px-4">
                    <span class="badge rounded-pill" style="background:var(--primary)">{{ item.tamanho }}</span>
                  </td>
                  <td class="small">{{ chocolateLabel(item.tipo_chocolate) }}</td>
                  <td class="small">{{ ucfirst(item.tipo_casca) }}</td>
                  <td class="small fw-bold" style="color:var(--primary)">{{ item.sabor_recheio }}</td>
                  <td class="text-center small">{{ item.quantidade }}</td>
                  <td class="text-end small text-muted">{{ fmt(item.preco_unitario) }}</td>
                  <td class="text-end fw-bold px-4">{{ fmt(item.subtotal) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagamentos -->
        <div class="card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2" style="color:var(--primary)"></i>Pagamentos</h6>
            <Link :href="route('pagamentos.create', { pedido_id: pedido.id })" class="btn btn-sm btn-outline-success rounded-pill px-3">
              <i class="bi bi-plus-lg me-1"></i> Adicionar
            </Link>
          </div>
          <div class="card-body p-0">
            <div v-if="!pedido.pagamentos?.length" class="text-muted small text-center py-4">
              <i class="bi bi-cash" style="font-size:1.5rem;opacity:.4;display:block"></i>
              Nenhum pagamento registrado
            </div>
            <table v-else class="table align-middle mb-0">
              <thead style="background:#f9fafb">
                <tr>
                  <th class="px-4 py-2 small">Data</th>
                  <th class="py-2 small">Tipo</th>
                  <th class="py-2 small">Forma</th>
                  <th class="py-2 small text-end px-4">Valor</th>
                  <th class="py-2 small text-center">Ações</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="pag in pedido.pagamentos" :key="pag.id">
                  <td class="px-4 small">{{ dtBr(pag.data_pagamento) }}</td>
                  <td class="small">{{ pag.tipo }}</td>
                  <td class="small text-muted">{{ formaLabel(pag.forma_pagamento) }}</td>
                  <td class="text-end fw-bold px-4 text-success">{{ fmt(pag.valor) }}</td>
                  <td class="text-center">
                    <div class="d-flex gap-1 justify-content-center">
                      <Link :href="route('pagamentos.edit', pag.id)"
                            class="btn btn-sm btn-outline-secondary rounded-pill px-2">
                        <i class="bi bi-pencil"></i>
                      </Link>
                      <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2"
                              @click="confirmDeletePag(pag)">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Observações -->
        <div v-if="pedido.observacoes" class="card mb-4">
          <div class="card-body">
            <h6 class="fw-bold mb-2"><i class="bi bi-chat-text me-2" style="color:var(--primary)"></i>Observações</h6>
            <p class="mb-0 text-muted">{{ pedido.observacoes }}</p>
          </div>
        </div>
      </div>

      <!-- Coluna direita -->
      <div class="col-lg-4">

        <!-- Resumo financeiro -->
        <div class="card mb-3" style="border: 2px solid var(--primary-light)">
          <div class="card-header" style="background: var(--primary-light)">
            <h6 class="mb-0 fw-bold" style="color:var(--primary)"><i class="bi bi-receipt me-2"></i>Resumo Financeiro</h6>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Subtotal:</span>
              <span class="fw-bold">{{ fmt(pedido.valor_total) }}</span>
            </div>
            <div v-if="pedido.desconto > 0" class="d-flex justify-content-between mb-2">
              <span class="text-danger">Desconto:</span>
              <span class="fw-bold text-danger">- {{ fmt(pedido.desconto) }}</span>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between mb-2">
              <span class="fw-bold">Total:</span>
              <span class="fw-bold fs-5" style="color:var(--primary)">{{ fmt(pedido.valor_final ?? pedido.valor_total) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-success">Total Pago:</span>
              <span class="fw-bold text-success">{{ fmt(pedido.total_pago ?? 0) }}</span>
            </div>
            <div v-if="(pedido.saldo ?? 0) > 0" class="d-flex justify-content-between">
              <span class="text-warning fw-bold">Saldo Devedor:</span>
              <span class="fw-bold text-warning fs-5">{{ fmt(pedido.saldo) }}</span>
            </div>
            <div v-else class="text-success small text-center mt-2">
              <i class="bi bi-check-circle-fill me-1"></i> Pedido quitado
            </div>
          </div>
        </div>

        <!-- Status -->
        <div class="card mb-3">
          <div class="card-body text-center">
            <h6 class="text-muted small mb-2">STATUS</h6>
            <span class="badge rounded-pill fs-6 px-4 py-2" :class="statusClass(pedido.status)">
              {{ statusLabel(pedido.status) }}
            </span>
          </div>
        </div>

        <!-- Entrega -->
        <div class="card mb-3">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold"><i class="bi bi-truck me-2" style="color:var(--primary)"></i>Entrega</h6>
            <Link v-if="!pedido.entrega" :href="route('entregas.create', { pedido_id: pedido.id })"
                  class="btn btn-sm btn-outline-primary rounded-pill px-2">
              <i class="bi bi-plus-lg me-1"></i> Adicionar
            </Link>
          </div>
          <div class="card-body">
            <div v-if="!pedido.tem_entrega" class="text-muted small text-center py-2">
              <i class="bi bi-bag me-1"></i> Retirada no local
            </div>
            <div v-else-if="pedido.entrega">
              <div class="mb-1 small">
                <i class="bi bi-geo-alt-fill me-1" style="color:var(--primary)"></i>
                {{ pedido.entrega.logradouro }}, {{ pedido.entrega.numero }}
                <span v-if="pedido.entrega.complemento"> — {{ pedido.entrega.complemento }}</span>
              </div>
              <div class="text-muted small mb-2">
                {{ pedido.entrega.bairro ? pedido.entrega.bairro + ' · ' : '' }}{{ pedido.entrega.cidade }} / {{ pedido.entrega.estado }}
              </div>
              <div class="d-flex align-items-center justify-content-between">
                <span class="badge rounded-pill" :class="entregaStatusClass(pedido.entrega.status)">
                  {{ entregaStatusLabel(pedido.entrega.status) }}
                </span>
                <Link :href="route('entregas.edit', pedido.entrega.id)" class="btn btn-sm btn-outline-secondary rounded-pill px-2">
                  <i class="bi bi-pencil"></i> Atualizar
                </Link>
              </div>
            </div>
            <div v-else class="text-muted small text-center py-2">
              <i class="bi bi-truck me-1"></i> Entrega pendente de cadastro
            </div>
          </div>
        </div>

        <!-- Cliente -->
        <div class="card">
          <div class="card-header">
            <h6 class="mb-0 fw-bold"><i class="bi bi-person-fill me-2" style="color:var(--primary)"></i>Cliente</h6>
          </div>
          <div class="card-body">
            <div class="fw-bold">{{ pedido.cliente_nome }}</div>
            <div class="text-muted small">{{ pedido.cliente_telefone || 'Telefone não informado' }}</div>
            <div v-if="pedido.cliente" class="mt-2">
              <Link :href="route('clientes.show', pedido.cliente.id)" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Ver perfil do cliente
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal excluir pagamento -->
    <div v-if="deletePag" class="modal d-block" style="background:rgba(0,0,0,.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
          <div class="modal-header border-0">
            <h5 class="modal-title fw-bold">Excluir Pagamento</h5>
            <button type="button" class="btn-close" @click="deletePag = null"></button>
          </div>
          <div class="modal-body">
            <p>Deseja remover o pagamento de <strong>{{ fmt(deletePag.valor) }}</strong>?</p>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-outline-secondary rounded-pill" @click="deletePag = null">Cancelar</button>
            <button class="btn btn-danger rounded-pill" @click="doDeletePag">
              <i class="bi bi-trash me-1"></i> Remover
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ pedido: Object });

const deletePag = ref(null);

function confirmDeletePag(pag) { deletePag.value = pag; }
function doDeletePag() {
  router.delete(route('pagamentos.destroy', deletePag.value.id), {
    onFinish: () => { deletePag.value = null; },
  });
}

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function dtBr(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('pt-BR');
}

function ucfirst(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }

const chocolates = { ao_leite: 'Ao Leite', meio_amargo: 'Meio Amargo', branco: 'Branco' };
function chocolateLabel(v) { return chocolates[v] || v; }

const formas = { dinheiro: 'Dinheiro', pix: 'PIX', cartao_credito: 'Cartão Crédito', cartao_debito: 'Cartão Débito', transferencia: 'Transferência' };
function formaLabel(v) { return formas[v] || v; }

const statusMap = {
  pendente:           { label: 'Pendente',           cls: 'badge-status-pendente' },
  confirmado:         { label: 'Confirmado',         cls: 'badge-status-confirmado' },
  aguardando_entrega: { label: 'Aguardando Entrega', cls: 'badge-status-aguardando' },
  entregue:           { label: 'Entregue',           cls: 'badge-status-entregue' },
  cancelado:          { label: 'Cancelado',          cls: 'badge-status-cancelado' },
};
function statusLabel(s) { return statusMap[s]?.label || s; }
function statusClass(s) { return statusMap[s]?.cls || ''; }

const entregaStatusMap = {
  pendente:           { label: 'Pendente',         cls: 'badge-status-pendente' },
  saiu_para_entrega:  { label: 'Saiu p/ Entrega',  cls: 'badge-status-confirmado' },
  entregue:           { label: 'Entregue',          cls: 'badge-status-entregue' },
};
function entregaStatusLabel(s) { return entregaStatusMap[s]?.label || s; }
function entregaStatusClass(s) { return entregaStatusMap[s]?.cls || ''; }
</script>
