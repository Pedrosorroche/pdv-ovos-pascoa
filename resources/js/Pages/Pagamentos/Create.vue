<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Novo Pagamento</h2>
        <p class="text-muted mb-0 small">Registrar entrada de pagamento</p>
      </div>
      <Link :href="route('pagamentos.index')" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </Link>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card">
          <div class="card-body">
            <form @submit.prevent="submit">

              <!-- Pedido -->
              <div class="mb-4">
                <label class="form-label fw-bold">Pedido <span class="text-danger">*</span></label>
                <select v-model="form.pedido_id" class="form-select"
                        :class="{ 'is-invalid': form.errors.pedido_id }"
                        @change="onPedidoChange">
                  <option value="">Selecione o pedido...</option>
                  <option v-for="p in pedidos" :key="p.id" :value="p.id">
                    #{{ p.id }} — {{ p.cliente_nome }}
                    (Total: {{ fmt(p.valor_final ?? p.valor_total) }})
                  </option>
                </select>
                <div v-if="form.errors.pedido_id" class="invalid-feedback">{{ form.errors.pedido_id }}</div>

                <!-- Resumo do pedido selecionado -->
                <div v-if="selectedPedido" class="mt-2 p-3 rounded" style="background: var(--primary-light); font-size:.85rem">
                  <div class="row">
                    <div class="col-4 text-center">
                      <div class="text-muted">Total</div>
                      <div class="fw-bold">{{ fmt(selectedPedido.valor_final ?? selectedPedido.valor_total) }}</div>
                    </div>
                    <div class="col-4 text-center">
                      <div class="text-muted">Já Pago</div>
                      <div class="fw-bold text-success">{{ fmt(pago) }}</div>
                    </div>
                    <div class="col-4 text-center">
                      <div class="text-muted">Faltante</div>
                      <div class="fw-bold" :class="faltante > 0 ? 'text-warning' : 'text-success'">
                        {{ fmt(faltante) }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row g-3">
                <!-- Valor -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Valor (R$) <span class="text-danger">*</span></label>
                  <input v-model.number="form.valor" type="number" step="0.01" min="0.01"
                         class="form-control" :class="{ 'is-invalid': form.errors.valor }" placeholder="0,00">
                  <div v-if="form.errors.valor" class="invalid-feedback">{{ form.errors.valor }}</div>
                </div>

                <!-- Data -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Data do Pagamento <span class="text-danger">*</span></label>
                  <input v-model="form.data_pagamento" type="date" class="form-control"
                         :class="{ 'is-invalid': form.errors.data_pagamento }">
                  <div v-if="form.errors.data_pagamento" class="invalid-feedback">{{ form.errors.data_pagamento }}</div>
                </div>

                <!-- Tipo -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Tipo <span class="text-danger">*</span></label>
                  <select v-model="form.tipo" class="form-select" :class="{ 'is-invalid': form.errors.tipo }">
                    <option v-for="(label, val) in tiposLabels" :key="val" :value="val">{{ label }}</option>
                  </select>
                  <div v-if="form.errors.tipo" class="invalid-feedback">{{ form.errors.tipo }}</div>
                </div>

                <!-- Forma -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Forma de Pagamento <span class="text-danger">*</span></label>
                  <select v-model="form.forma_pagamento" class="form-select"
                          :class="{ 'is-invalid': form.errors.forma_pagamento }">
                    <option v-for="(label, val) in formasLabels" :key="val" :value="val">{{ label }}</option>
                  </select>
                  <div v-if="form.errors.forma_pagamento" class="invalid-feedback">{{ form.errors.forma_pagamento }}</div>
                </div>

                <!-- Observações -->
                <div class="col-12">
                  <label class="form-label fw-bold">Observações</label>
                  <textarea v-model="form.observacoes" class="form-control" rows="2"
                            placeholder="Alguma observação sobre este pagamento?"></textarea>
                </div>
              </div>

              <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="form.processing">
                  <i class="bi bi-check-lg me-2"></i>
                  {{ form.processing ? 'Salvando...' : 'Registrar Pagamento' }}
                </button>
                <Link :href="route('pagamentos.index')" class="btn btn-outline-secondary rounded-pill px-4">
                  Cancelar
                </Link>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  pedidos: Array,
  tiposLabels: Object,
  formasLabels: Object,
  pedidoId: [Number, String],
});

const tiposLabels = props.tiposLabels || { entrada: 'Entrada', total: 'Total', complemento: 'Complemento' };
const formasLabels = props.formasLabels || { dinheiro: 'Dinheiro', pix: 'PIX', cartao_credito: 'Cartão Crédito', cartao_debito: 'Cartão Débito', transferencia: 'Transferência' };

// Formata data de hoje YYYY-MM-DD
const today = new Date().toISOString().split('T')[0];

const form = useForm({
  pedido_id:       props.pedidoId ? Number(props.pedidoId) : '',
  valor:           '',
  tipo:            'entrada',
  forma_pagamento: 'pix',
  data_pagamento:  today,
  observacoes:     '',
});

const selectedPedido = computed(() =>
  props.pedidos.find(p => p.id === Number(form.pedido_id)) || null
);

const pago = computed(() => {
  if (!selectedPedido.value) return 0;
  return selectedPedido.value.pagamentos?.reduce((s, p) => s + Number(p.valor || 0), 0) || 0;
});

const faltante = computed(() => {
  if (!selectedPedido.value) return 0;
  const total = selectedPedido.value.valor_final ?? selectedPedido.value.valor_total ?? 0;
  return Math.max(0, total - pago.value);
});

function onPedidoChange() {
  if (faltante.value > 0) {
    form.valor = faltante.value;
  }
}

function submit() {
  form.post(route('pagamentos.store'));
}

function fmt(val) {
  return 'R$ ' + Number(val || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
</script>
