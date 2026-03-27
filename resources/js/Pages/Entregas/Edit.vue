<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">Editar Entrega #{{ entrega.id }}</h2>
        <p class="text-muted mb-0 small">Pedido #{{ entrega.pedido_id }} — {{ entrega.pedido?.cliente_nome }}</p>
      </div>
      <Link :href="route('entregas.show', entrega.id)" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </Link>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card">
          <div class="card-body">
            <form @submit.prevent="submit">

              <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>Endereço</h6>
              <div class="row g-3 mb-4">
                <div class="col-12">
                  <label class="form-label small fw-bold">Logradouro <span class="text-danger">*</span></label>
                  <input v-model="form.logradouro" type="text" class="form-control"
                         :class="{ 'is-invalid': form.errors.logradouro }" placeholder="Rua, Av...">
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
              </div>

              <hr>
              <h6 class="fw-bold mb-3 mt-3"><i class="bi bi-truck me-2" style="color:var(--primary)"></i>Status da Entrega</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-bold">Status <span class="text-danger">*</span></label>
                  <select v-model="form.status" class="form-select"
                          :class="{ 'is-invalid': form.errors.status }">
                    <option v-for="(label, val) in statusLabels" :key="val" :value="val">{{ label }}</option>
                  </select>
                  <div v-if="form.errors.status" class="invalid-feedback">{{ form.errors.status }}</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-bold">Data de Entrega</label>
                  <input v-model="form.data_entrega" type="date" class="form-control">
                  <div class="form-text">Preenchida automaticamente ao marcar como entregue</div>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-bold">Observações</label>
                  <textarea v-model="form.observacoes" class="form-control" rows="2"></textarea>
                </div>
              </div>

              <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="form.processing">
                  <i class="bi bi-check-lg me-2"></i>
                  {{ form.processing ? 'Salvando...' : 'Salvar Alterações' }}
                </button>
                <Link :href="route('entregas.show', entrega.id)" class="btn btn-outline-secondary rounded-pill px-4">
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

const props = defineProps({ entrega: Object, statusLabels: Object });

const statusLabels = props.statusLabels || {
  pendente: 'Pendente',
  saiu_para_entrega: 'Saiu para Entrega',
  entregue: 'Entregue',
};

const form = useForm({
  logradouro:   props.entrega.logradouro,
  numero:       props.entrega.numero || '',
  complemento:  props.entrega.complemento || '',
  bairro:       props.entrega.bairro || '',
  cidade:       props.entrega.cidade,
  estado:       props.entrega.estado || 'SP',
  cep:          props.entrega.cep || '',
  status:       props.entrega.status,
  data_entrega: props.entrega.data_entrega || '',
  observacoes:  props.entrega.observacoes || '',
});

function submit() {
  form.put(route('entregas.update', props.entrega.id));
}
</script>
