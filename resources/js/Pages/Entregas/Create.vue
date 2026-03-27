<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Cadastrar Entrega</h2>
        <p class="text-muted mb-0 small">Vincular entrega a um pedido existente</p>
      </div>
      <Link :href="route('entregas.index')" class="btn btn-outline-secondary rounded-pill px-3">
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
                <select v-model="form.pedido_id" class="form-select form-select-lg"
                        :class="{ 'is-invalid': form.errors.pedido_id }">
                  <option value="">Selecione o pedido...</option>
                  <option v-for="p in pedidos" :key="p.id" :value="p.id">
                    #{{ p.id }} — {{ p.cliente_nome }}
                  </option>
                </select>
                <div v-if="form.errors.pedido_id" class="invalid-feedback">{{ form.errors.pedido_id }}</div>
                <div v-if="!pedidos.length" class="form-text text-warning">
                  <i class="bi bi-info-circle me-1"></i>Nenhum pedido disponível para entrega.
                </div>
              </div>

              <hr class="my-4">
              <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>Endereço</h6>

              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label small fw-bold">Logradouro <span class="text-danger">*</span></label>
                  <input v-model="form.logradouro" type="text" class="form-control"
                         :class="{ 'is-invalid': form.errors.logradouro }" placeholder="Rua, Av., Alameda...">
                  <div v-if="form.errors.logradouro" class="invalid-feedback">{{ form.errors.logradouro }}</div>
                </div>
                <div class="col-4">
                  <label class="form-label small fw-bold">Número</label>
                  <input v-model="form.numero" type="text" class="form-control" placeholder="Nº">
                </div>
                <div class="col-8">
                  <label class="form-label small fw-bold">Complemento</label>
                  <input v-model="form.complemento" type="text" class="form-control" placeholder="Apto, Bloco...">
                </div>
                <div class="col-12">
                  <label class="form-label small fw-bold">Bairro</label>
                  <input v-model="form.bairro" type="text" class="form-control">
                </div>
                <div class="col-7">
                  <label class="form-label small fw-bold">Cidade <span class="text-danger">*</span></label>
                  <input v-model="form.cidade" type="text" class="form-control"
                         :class="{ 'is-invalid': form.errors.cidade }">
                  <div v-if="form.errors.cidade" class="invalid-feedback">{{ form.errors.cidade }}</div>
                </div>
                <div class="col-2">
                  <label class="form-label small fw-bold">UF</label>
                  <input v-model="form.estado" type="text" class="form-control" maxlength="2">
                </div>
                <div class="col-3">
                  <label class="form-label small fw-bold">CEP</label>
                  <input v-model="form.cep" type="text" class="form-control" placeholder="00000-000">
                </div>
                <div class="col-12">
                  <label class="form-label small fw-bold">Observações da Entrega</label>
                  <textarea v-model="form.observacoes" class="form-control" rows="2"
                            placeholder="Ponto de referência, instruções..."></textarea>
                </div>
              </div>

              <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="form.processing">
                  <i class="bi bi-truck me-2"></i>
                  {{ form.processing ? 'Cadastrando...' : 'Cadastrar Entrega' }}
                </button>
                <Link :href="route('entregas.index')" class="btn btn-outline-secondary rounded-pill px-4">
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

const props = defineProps({ pedidos: Array, pedidoId: [Number, String] });

const form = useForm({
  pedido_id:   props.pedidoId ? Number(props.pedidoId) : '',
  logradouro:  '',
  numero:      '',
  complemento: '',
  bairro:      '',
  cidade:      '',
  estado:      'SP',
  cep:         '',
  observacoes: '',
});

function submit() {
  form.post(route('entregas.store'));
}
</script>
