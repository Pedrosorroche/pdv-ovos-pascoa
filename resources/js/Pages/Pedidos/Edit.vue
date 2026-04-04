<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Editar Pedido #{{ pedido.id }}</h2>
        <p class="text-muted mb-0 small">{{ pedido.cliente_nome }}</p>
      </div>
      <Link :href="route('pedidos.show', pedido.id)" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </Link>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <form @submit.prevent="submit">

              <div class="mb-4">
                <label class="form-label fw-bold">Status do Pedido</label>
                <select v-model="form.status" class="form-select form-select-lg"
                        :class="{ 'is-invalid': form.errors.status }">
                  <option value="pendente">🕐 Pendente</option>
                  <option value="confirmado">✅ Confirmado</option>
                  <option value="aguardando_entrega">📦 Aguardando Entrega</option>
                  <option value="entregue">🚀 Entregue</option>
                  <option value="cancelado">❌ Cancelado</option>
                </select>
                <div v-if="form.errors.status" class="invalid-feedback">{{ form.errors.status }}</div>
              </div>

              <div class="mb-4">
                <label class="form-label fw-bold">Observações</label>
                <textarea v-model="form.observacoes" class="form-control" rows="4"
                          placeholder="Alguma observação sobre o pedido?"></textarea>
              </div>

              <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="form.processing">
                  <i class="bi bi-check-lg me-2"></i>
                  {{ form.processing ? 'Salvando...' : 'Salvar Alterações' }}
                </button>
                <Link :href="route('pedidos.show', pedido.id)" class="btn btn-outline-secondary rounded-pill px-4">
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

const props = defineProps({ pedido: Object });

const form = useForm({
  status:      props.pedido.status,
  observacoes: props.pedido.observacoes || '',
});

function submit() {
  form.put(route('pedidos.update', props.pedido.id));
}
</script>
