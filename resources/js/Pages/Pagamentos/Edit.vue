<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Editar Pagamento</h2>
        <p class="text-muted mb-0 small">Pedido #{{ pagamento.pedido_id }} — {{ pagamento.pedido?.cliente_nome }}</p>
      </div>
      <Link :href="route('pedidos.show', pagamento.pedido_id)" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </Link>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <form @submit.prevent="submit">

              <div class="row g-3">
                <!-- Valor -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Valor (R$) <span class="text-danger">*</span></label>
                  <input v-model.number="form.valor" type="number" step="0.01" min="0.01"
                         class="form-control" :class="{ 'is-invalid': form.errors.valor }">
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
                  <textarea v-model="form.observacoes" class="form-control" rows="3"></textarea>
                </div>
              </div>

              <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="form.processing">
                  <i class="bi bi-check-lg me-2"></i>
                  {{ form.processing ? 'Salvando...' : 'Salvar Alterações' }}
                </button>
                <Link :href="route('pedidos.show', pagamento.pedido_id)" class="btn btn-outline-secondary rounded-pill px-4">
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
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ pagamento: Object, tiposLabels: Object, formasLabels: Object });

const tiposLabels = props.tiposLabels || { entrada: 'Entrada', total: 'Total', complemento: 'Complemento' };
const formasLabels = props.formasLabels || { dinheiro: 'Dinheiro', pix: 'PIX', cartao_credito: 'Cartão Crédito', cartao_debito: 'Cartão Débito', transferencia: 'Transferência' };

const form = useForm({
  valor:           props.pagamento.valor,
  tipo:            props.pagamento.tipo,
  forma_pagamento: props.pagamento.forma_pagamento,
  data_pagamento:  props.pagamento.data_pagamento,
  observacoes:     props.pagamento.observacoes || '',
});

function submit() {
  form.put(route('pagamentos.update', props.pagamento.id));
}
</script>
