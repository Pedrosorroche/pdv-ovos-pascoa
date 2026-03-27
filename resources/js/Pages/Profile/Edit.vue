<template>
  <AppLayout>
    <div class="mb-4">
      <h2 class="fw-800 mb-0" style="font-weight:800">Meu Perfil</h2>
      <p class="text-muted mb-0 small">Atualize suas informações de conta</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-6">

        <!-- Dados do perfil -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0 fw-bold"><i class="bi bi-person-fill me-2" style="color:var(--primary)"></i>Informações do Perfil</h6>
          </div>
          <div class="card-body">
            <div v-if="status === 'profile-updated'" class="alert alert-success small">
              <i class="bi bi-check-circle-fill me-1"></i> Perfil atualizado com sucesso!
            </div>
            <form @submit.prevent="profileForm.patch(route('profile.update'))">
              <div class="mb-3">
                <label class="form-label fw-bold">Nome</label>
                <input v-model="profileForm.name" type="text" class="form-control"
                       :class="{ 'is-invalid': profileForm.errors.name }">
                <div v-if="profileForm.errors.name" class="invalid-feedback">{{ profileForm.errors.name }}</div>
              </div>
              <div class="mb-4">
                <label class="form-label fw-bold">E-mail</label>
                <input v-model="profileForm.email" type="email" class="form-control"
                       :class="{ 'is-invalid': profileForm.errors.email }">
                <div v-if="profileForm.errors.email" class="invalid-feedback">{{ profileForm.errors.email }}</div>
              </div>
              <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="profileForm.processing">
                <i class="bi bi-check-lg me-2"></i>
                {{ profileForm.processing ? 'Salvando...' : 'Atualizar Perfil' }}
              </button>
            </form>
          </div>
        </div>

        <!-- Alterar senha -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill me-2" style="color:var(--primary)"></i>Alterar Senha</h6>
          </div>
          <div class="card-body">
            <div v-if="status === 'password-updated'" class="alert alert-success small">
              <i class="bi bi-check-circle-fill me-1"></i> Senha alterada com sucesso!
            </div>
            <form @submit.prevent="passwordForm.put(route('password.update'))">
              <div class="mb-3">
                <label class="form-label fw-bold">Senha Atual</label>
                <input v-model="passwordForm.current_password" type="password" class="form-control"
                       :class="{ 'is-invalid': passwordForm.errors.current_password }">
                <div v-if="passwordForm.errors.current_password" class="invalid-feedback">{{ passwordForm.errors.current_password }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold">Nova Senha</label>
                <input v-model="passwordForm.password" type="password" class="form-control"
                       :class="{ 'is-invalid': passwordForm.errors.password }">
                <div v-if="passwordForm.errors.password" class="invalid-feedback">{{ passwordForm.errors.password }}</div>
              </div>
              <div class="mb-4">
                <label class="form-label fw-bold">Confirmar Nova Senha</label>
                <input v-model="passwordForm.password_confirmation" type="password" class="form-control">
              </div>
              <button type="submit" class="btn btn-primary rounded-pill px-5" :disabled="passwordForm.processing">
                <i class="bi bi-key me-2"></i>
                {{ passwordForm.processing ? 'Salvando...' : 'Alterar Senha' }}
              </button>
            </form>
          </div>
        </div>

        <!-- Excluir conta -->
        <div class="card border-danger">
          <div class="card-header border-danger bg-danger bg-opacity-10">
            <h6 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Zona de Perigo</h6>
          </div>
          <div class="card-body">
            <p class="text-muted small mb-3">Uma vez excluída, sua conta não poderá ser recuperada.</p>
            <button type="button" class="btn btn-danger rounded-pill px-4" @click="showDeleteModal = true">
              <i class="bi bi-trash me-2"></i> Excluir Conta
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal excluir conta -->
    <div v-if="showDeleteModal" class="modal d-block" style="background:rgba(0,0,0,.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
          <div class="modal-header border-0">
            <h5 class="modal-title fw-bold text-danger">Excluir Conta</h5>
            <button type="button" class="btn-close" @click="showDeleteModal = false"></button>
          </div>
          <div class="modal-body">
            <p>Esta ação é <strong>irreversível</strong>. Por favor, insira sua senha para confirmar.</p>
            <div class="mb-3">
              <label class="form-label small fw-bold">Senha</label>
              <input v-model="deleteForm.password" type="password" class="form-control"
                     :class="{ 'is-invalid': deleteForm.errors.password }" placeholder="Sua senha atual">
              <div v-if="deleteForm.errors.password" class="invalid-feedback">{{ deleteForm.errors.password }}</div>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button class="btn btn-outline-secondary rounded-pill" @click="showDeleteModal = false">Cancelar</button>
            <button class="btn btn-danger rounded-pill" @click="deleteAccount" :disabled="deleteForm.processing">
              <i class="bi bi-trash me-1"></i> Excluir Minha Conta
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
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ user: Object, status: String });

const profileForm = useForm({
  name:  props.user.name,
  email: props.user.email,
});

const passwordForm = useForm({
  current_password:      '',
  password:              '',
  password_confirmation: '',
});

const deleteForm = useForm({ password: '' });
const showDeleteModal = ref(false);

function deleteAccount() {
  deleteForm.delete(route('profile.destroy'), {
    onSuccess: () => { showDeleteModal.value = false; },
  });
}
</script>
