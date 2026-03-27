<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0" style="font-weight:800">Editar Cliente</h2>
      <Link :href="route('clientes.index')" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </Link>
    </div>

    <div class="card" style="max-width:600px">
      <div class="card-body">
        <form @submit.prevent="submit">
          <div class="mb-3">
            <label class="form-label fw-bold">Nome <span class="text-danger">*</span></label>
            <input v-model="form.nome" type="text" class="form-control" :class="{ 'is-invalid': form.errors.nome }" required>
            <div v-if="form.errors.nome" class="invalid-feedback">{{ form.errors.nome }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Telefone / WhatsApp</label>
            <input v-model="form.telefone" type="text" class="form-control" placeholder="(00) 00000-0000">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">E-mail</label>
            <input v-model="form.email" type="email" class="form-control" :class="{ 'is-invalid': form.errors.email }">
            <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Observações</label>
            <textarea v-model="form.observacoes" class="form-control" rows="3"></textarea>
          </div>
          <button type="submit" class="btn btn-primary rounded-pill px-4" :disabled="form.processing">
            <i class="bi bi-check-lg me-1"></i> Atualizar
          </button>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ cliente: Object });

const form = useForm({
  nome: props.cliente.nome,
  telefone: props.cliente.telefone || '',
  email: props.cliente.email || '',
  observacoes: props.cliente.observacoes || '',
});

function submit() { form.put(route('clientes.update', props.cliente.id)); }
</script>
