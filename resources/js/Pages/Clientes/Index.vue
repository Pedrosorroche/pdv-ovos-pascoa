<template>
  <AppLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0" style="font-weight:800"><i class="bi bi-people me-2"></i>Clientes</h2>
      <Link :href="route('clientes.create')" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Novo Cliente
      </Link>
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr><th>#</th><th>Nome</th><th>Telefone</th><th>E-mail</th><th>Pedidos</th><th>Ações</th></tr>
            </thead>
            <tbody>
              <tr v-for="c in clientes.data" :key="c.id">
                <td class="text-muted small">{{ c.id }}</td>
                <td><strong>{{ c.nome }}</strong></td>
                <td>{{ c.telefone || '—' }}</td>
                <td>{{ c.email || '—' }}</td>
                <td><span class="badge bg-secondary">{{ c.pedidos_count }}</span></td>
                <td>
                  <Link :href="route('clientes.show', c.id)" class="btn btn-sm btn-outline-primary me-1">
                    <i class="bi bi-eye"></i>
                  </Link>
                  <Link :href="route('clientes.edit', c.id)" class="btn btn-sm btn-outline-warning me-1">
                    <i class="bi bi-pencil"></i>
                  </Link>
                  <button @click="destroy(c)" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
              <tr v-if="!clientes.data.length">
                <td colspan="6" class="text-center text-muted py-4">Nenhum cliente cadastrado.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Paginação -->
    <nav v-if="clientes.last_page > 1" class="mt-3 d-flex justify-content-center">
      <ul class="pagination">
        <li v-for="link in clientes.links" :key="link.label" class="page-item" :class="{ active: link.active, disabled: !link.url }">
          <Link v-if="link.url" class="page-link" :href="link.url" v-html="link.label"></Link>
          <span v-else class="page-link" v-html="link.label"></span>
        </li>
      </ul>
    </nav>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ clientes: Object });

function destroy(c) {
  if (confirm(`Excluir cliente "${c.nome}"?`)) {
    router.delete(route('clientes.destroy', c.id));
  }
}
</script>
