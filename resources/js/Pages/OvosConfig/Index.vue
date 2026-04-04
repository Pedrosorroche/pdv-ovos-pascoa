<template>
  <AppLayout>
    <!-- Cabeçalho -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-800 mb-0" style="font-weight:800">🥚 Configurações de Ovos</h2>
        <p class="text-muted mb-0 small">Gerencie tamanhos, chocolates, cascas e sabores disponíveis</p>
      </div>
      <button class="btn btn-primary rounded-pill px-4" @click="openCreate()">
        <i class="bi bi-plus-lg me-2"></i> Nova Opção
      </button>
    </div>

    <!-- Abas por tipo -->
    <ul class="nav nav-pills mb-4 gap-2">
      <li class="nav-item" v-for="t in tipos" :key="t.key">
        <button class="nav-link rounded-pill" :class="{ active: tab === t.key }" @click="tab = t.key">
          {{ t.icon }} {{ t.label }}
          <span class="badge rounded-pill ms-1"
                :class="tab === t.key ? 'bg-white text-primary' : 'bg-primary text-white'"
                style="font-size:.7rem">
            {{ porTipo(t.key).length }}
          </span>
        </button>
      </li>
    </ul>

    <!-- Grade de opções -->
    <div class="row g-3">
      <div v-if="!porTipo(tab).length" class="col-12 text-center py-5 text-muted">
        <i class="bi bi-inbox" style="font-size:3rem;opacity:.4"></i>
        <p class="mt-2">Nenhuma opção cadastrada para este tipo.</p>
      </div>

      <div v-for="opcao in porTipo(tab)" :key="opcao.id" class="col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm" :class="{ 'opacity-50': !opcao.ativo }">
          <div class="card-body text-center py-4">
            <div style="font-size:2rem">{{ opcao.icone || '🥚' }}</div>
            <div class="fw-bold mt-1">{{ opcao.label }}</div>
            <div v-if="opcao.descricao" class="text-muted small">{{ opcao.descricao }}</div>
            <div v-if="tab === 'tamanho'" class="mt-2">
              <span class="badge bg-primary rounded-pill">R$ {{ fmt(opcao.preco_base) }}</span>
            </div>
            <div v-if="tab === 'casca' || tab === 'sabor'" class="mt-2">
              <span v-if="opcao.preco_adicional > 0" class="badge bg-warning text-dark rounded-pill">
                + R$ {{ fmt(opcao.preco_adicional) }}
              </span>
              <span v-else class="badge bg-success rounded-pill">Incluso</span>
            </div>
            <div v-if="tab === 'sabor' && opcao.categoria" class="mt-1">
              <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary);font-size:.7rem">
                {{ opcao.categoria }}
              </span>
            </div>
            <div class="mt-2">
              <span class="badge rounded-pill" :class="opcao.ativo ? 'bg-success' : 'bg-secondary'">
                {{ opcao.ativo ? 'Ativo' : 'Inativo' }}
              </span>
            </div>
          </div>
          <div class="card-footer d-flex gap-2 justify-content-center py-2">
            <button class="btn btn-sm btn-outline-primary rounded-pill px-3" @click="openEdit(opcao)">
              <i class="bi bi-pencil"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" @click="confirmDelete(opcao)">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ Modal Criar / Editar ═══ -->
    <div v-if="modal" class="modal d-block" style="background:rgba(0,0,0,.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold">{{ editTarget ? 'Editar Opção' : 'Nova Opção' }}</h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveModal">

              <!-- Tipo (só no create) -->
              <div class="mb-3" v-if="!editTarget">
                <label class="form-label small fw-bold">Tipo <span class="text-danger">*</span></label>
                <select v-model="form.tipo" class="form-select" required>
                  <option v-for="t in tipos" :key="t.key" :value="t.key">{{ t.icon }} {{ t.label }}</option>
                </select>
              </div>

              <!-- Código (só no create) -->
              <div class="mb-3" v-if="!editTarget">
                <label class="form-label small fw-bold">Código <span class="text-danger">*</span>
                  <span class="text-muted fw-normal">(único por tipo, sem espaços)</span>
                </label>
                <input v-model="form.codigo" type="text" class="form-control"
                       :class="{ 'is-invalid': formErrors.codigo }"
                       placeholder="ex: P, ao_leite, brigadeiro_novo" required>
                <div v-if="formErrors.codigo" class="invalid-feedback">{{ formErrors.codigo }}</div>
              </div>

              <!-- Label -->
              <div class="mb-3">
                <label class="form-label small fw-bold">Nome / Label <span class="text-danger">*</span></label>
                <input v-model="form.label" type="text" class="form-control"
                       :class="{ 'is-invalid': formErrors.label }"
                       placeholder="ex: Pequeno (P), Brigadeiro Belga" required>
                <div v-if="formErrors.label" class="invalid-feedback">{{ formErrors.label }}</div>
              </div>

              <!-- Descrição -->
              <div class="mb-3">
                <label class="form-label small fw-bold">Descrição</label>
                <input v-model="form.descricao" type="text" class="form-control" placeholder="Descrição curta (opcional)">
              </div>

              <!-- Ícone -->
              <div class="mb-3">
                <label class="form-label small fw-bold">Ícone (emoji)</label>
                <input v-model="form.icone" type="text" class="form-control" maxlength="5" placeholder="🥚">
              </div>

              <!-- Preço Base (tamanho) -->
              <div v-if="(form.tipo || tab) === 'tamanho'" class="mb-3">
                <label class="form-label small fw-bold">Preço Base (R$) <span class="text-danger">*</span></label>
                <input v-model.number="form.preco_base" type="number" step="0.01" min="0" class="form-control" placeholder="0,00">
              </div>

              <!-- Preço Adicional (casca / sabor) -->
              <div v-if="['casca','sabor'].includes(form.tipo || tab)" class="mb-3">
                <label class="form-label small fw-bold">Preço Adicional (R$)</label>
                <input v-model.number="form.preco_adicional" type="number" step="0.01" min="0" class="form-control" placeholder="0,00">
              </div>

              <!-- Categoria (sabor) -->
              <div v-if="(form.tipo || tab) === 'sabor'" class="mb-3">
                <label class="form-label small fw-bold">Categoria</label>
                <input v-model="form.categoria" type="text" class="form-control" placeholder="ex: Clássico, Premium, Ultra">
              </div>

              <!-- Ordem -->
              <div class="mb-3">
                <label class="form-label small fw-bold">Ordem de exibição</label>
                <input v-model.number="form.ordem" type="number" min="0" class="form-control" placeholder="0">
              </div>

              <!-- Ativo -->
              <div class="form-check form-switch" v-if="editTarget">
                <input v-model="form.ativo" class="form-check-input" type="checkbox" style="width:2rem;height:1rem">
                <label class="form-check-label fw-bold ms-1">Ativo</label>
              </div>

            </form>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-outline-secondary rounded-pill" @click="closeModal">Cancelar</button>
            <button class="btn btn-primary rounded-pill px-4" @click="saveModal" :disabled="saving">
              <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
              {{ editTarget ? 'Salvar' : 'Criar' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ Modal Confirmar Exclusão ═══ -->
    <div v-if="deleteTarget" class="modal d-block" style="background:rgba(0,0,0,.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold">Confirmar Exclusão</h5>
            <button type="button" class="btn-close" @click="deleteTarget = null"></button>
          </div>
          <div class="modal-body">
            <p>Deseja remover a opção <strong>{{ deleteTarget.label }}</strong>?</p>
            <p class="text-danger small"><i class="bi bi-exclamation-triangle me-1"></i>
              Pedidos existentes com este valor não serão afetados, mas ele deixará de aparecer em novos pedidos.
            </p>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-outline-secondary rounded-pill" @click="deleteTarget = null">Cancelar</button>
            <button class="btn btn-danger rounded-pill" @click="doDelete">
              <i class="bi bi-trash me-1"></i> Remover
            </button>
          </div>
        </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({ opcoes: Array });

const tipos = [
  { key: 'tamanho',   label: 'Tamanhos',   icon: '📏' },
  { key: 'chocolate', label: 'Chocolates',  icon: '🍫' },
  { key: 'casca',     label: 'Cascas',      icon: '🟤' },
  { key: 'sabor',     label: 'Sabores',     icon: '🍬' },
];

const tab = ref('tamanho');
const modal = ref(false);
const editTarget = ref(null);
const deleteTarget = ref(null);
const saving = ref(false);
const formErrors = ref({});

const emptyForm = () => ({
  tipo: tab.value,
  codigo: '',
  label: '',
  descricao: '',
  icone: '',
  preco_base: 0,
  preco_adicional: 0,
  categoria: '',
  ordem: 0,
  ativo: true,
});

const form = ref(emptyForm());

function porTipo(tipo) {
  return (props.opcoes || []).filter(o => o.tipo === tipo);
}

function openCreate() {
  editTarget.value = null;
  formErrors.value = {};
  form.value = emptyForm();
  modal.value = true;
}

function openEdit(opcao) {
  editTarget.value = opcao;
  formErrors.value = {};
  form.value = {
    tipo:            opcao.tipo,
    codigo:          opcao.codigo,
    label:           opcao.label,
    descricao:       opcao.descricao || '',
    icone:           opcao.icone || '',
    preco_base:      Number(opcao.preco_base) || 0,
    preco_adicional: Number(opcao.preco_adicional) || 0,
    categoria:       opcao.categoria || '',
    ordem:           opcao.ordem || 0,
    ativo:           opcao.ativo,
  };
  modal.value = true;
}

function closeModal() {
  modal.value = false;
  editTarget.value = null;
  formErrors.value = {};
}

function saveModal() {
  saving.value = true;
  formErrors.value = {};

  const payload = { ...form.value };

  if (editTarget.value) {
    router.put(route('ovos-config.update', editTarget.value.id), payload, {
      preserveState: true,
      onSuccess: () => { saving.value = false; closeModal(); },
      onError: (errors) => { saving.value = false; formErrors.value = errors; },
    });
  } else {
    router.post(route('ovos-config.store'), payload, {
      preserveState: true,
      onSuccess: () => { saving.value = false; closeModal(); },
      onError: (errors) => { saving.value = false; formErrors.value = errors; },
    });
  }
}

function confirmDelete(opcao) { deleteTarget.value = opcao; }

function doDelete() {
  router.delete(route('ovos-config.destroy', deleteTarget.value.id), {
    preserveState: true,
    onFinish: () => { deleteTarget.value = null; },
  });
}

function fmt(val) {
  return Number(val || 0).toFixed(2).replace('.', ',');
}
</script>
