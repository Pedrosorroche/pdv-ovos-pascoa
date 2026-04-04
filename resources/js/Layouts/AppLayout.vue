<template>
  <div>
    <!-- ═══ MOBILE TOP BAR ═══ -->
    <header class="mobile-topbar">
      <div class="mobile-topbar-inner">
        <span class="mobile-brand">🥚 Ovos de Páscoa</span>
        <div class="mobile-topbar-actions">
          <Link :href="route('pedidos.create')" class="mobile-fab-mini">
            <i class="bi bi-plus-lg"></i>
          </Link>
          <div class="mobile-avatar" @click="userMenuOpen = !userMenuOpen">
            {{ initials }}
          </div>
        </div>
      </div>
      <!-- User dropdown -->
      <div v-if="userMenuOpen" class="mobile-user-menu">
        <div class="mum-user">
          <div class="mum-avatar">{{ initials }}</div>
          <div>
            <div class="fw-bold" style="font-size:.9rem">{{ $page.props.auth.user?.name }}</div>
            <div class="text-muted" style="font-size:.75rem">{{ $page.props.auth.user?.email }}</div>
          </div>
        </div>
        <Link :href="route('profile.edit')" class="mum-item" @click="userMenuOpen = false">
          <i class="bi bi-person-fill me-2"></i> Meu Perfil
        </Link>
        <button class="mum-item mum-logout" @click="logout">
          <i class="bi bi-box-arrow-left me-2"></i> Sair
        </button>
      </div>
      <div v-if="userMenuOpen" class="overlay show" @click="userMenuOpen = false"></div>
    </header>

    <!-- ═══ DESKTOP SIDEBAR ═══ -->
    <nav class="sidebar">
      <div class="brand">
        <h4>🥚 Ovos de Páscoa</h4>
        <small>Sistema de Gestão</small>
      </div>
      <ul class="nav flex-column mt-3">
        <li class="nav-item">
          <Link :href="route('dashboard')" class="nav-link" :class="{ active: isActive('dashboard') }">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
          </Link>
        </li>
        <li class="nav-item">
          <Link :href="route('pedidos.create')" class="nav-link nav-link-new">
            <i class="bi bi-plus-circle-fill"></i> Novo Pedido
          </Link>
        </li>
        <li class="nav-item mt-1">
          <Link :href="route('clientes.index')" class="nav-link" :class="{ active: isActive('clientes.') }">
            <i class="bi bi-people-fill"></i> Clientes
          </Link>
        </li>
        <li class="nav-item">
          <Link :href="route('pedidos.index')" class="nav-link" :class="{ active: isActive('pedidos.') }">
            <i class="bi bi-bag-fill"></i> Pedidos
          </Link>
        </li>
        <li class="nav-item">
          <Link :href="route('producao.index')" class="nav-link" :class="{ active: isActive('producao.') }">
            <i class="bi bi-tools"></i> Produção
          </Link>
        </li>
        <li class="nav-item">
          <Link :href="route('pagamentos.index')" class="nav-link" :class="{ active: isActive('pagamentos.') }">
            <i class="bi bi-cash-stack"></i> Pagamentos
          </Link>
        </li>
        <li class="nav-item">
          <Link :href="route('entregas.index')" class="nav-link" :class="{ active: isActive('entregas.') }">
            <i class="bi bi-truck"></i> Entregas
          </Link>
        </li>
        <li class="nav-item mt-2">
          <div class="px-3 py-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.45);font-weight:600">Configurações</div>
        </li>
        <li class="nav-item">
          <Link :href="route('ovos-config.index')" class="nav-link" :class="{ active: isActive('ovos-config.') }">
            <i class="bi bi-sliders"></i> Tipos de Ovo
          </Link>
        </li>
      </ul>

      <div class="sidebar-footer">
        <div class="user-info">
          <i class="bi bi-person-circle"></i>
          <span>{{ $page.props.auth.user?.name }}</span>
        </div>
        <div class="d-flex gap-2">
          <Link :href="route('profile.edit')" class="btn-logout" style="flex:1;text-align:center;text-decoration:none;display:block">
            <i class="bi bi-person"></i>
          </Link>
          <form @submit.prevent="logout" style="flex:2">
            <button type="submit" class="btn-logout w-100">
              <i class="bi bi-box-arrow-left me-1"></i> Sair
            </button>
          </form>
        </div>
      </div>
    </nav>

    <!-- ═══ MAIN CONTENT ═══ -->
    <div class="main-content">
      <!-- Flash Messages -->
      <div v-if="$page.props.flash.success" class="flash-toast flash-success">
        <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
      </div>
      <div v-if="$page.props.flash.error" class="flash-toast flash-error">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $page.props.flash.error }}
      </div>

      <slot />
    </div>

    <!-- ═══ MOBILE BOTTOM NAV ═══ -->
    <nav class="bottom-nav">
      <Link :href="route('dashboard')" class="bn-item" :class="{ active: isActive('dashboard') }">
        <i class="bi bi-grid-1x2-fill bn-icon"></i>
        <span class="bn-label">Início</span>
      </Link>
      <Link :href="route('clientes.index')" class="bn-item" :class="{ active: isActive('clientes.') }">
        <i class="bi bi-people-fill bn-icon"></i>
        <span class="bn-label">Clientes</span>
      </Link>
      <!-- FAB central -->
      <Link :href="route('pedidos.create')" class="bn-fab">
        <i class="bi bi-plus-lg" style="font-size:1.4rem"></i>
      </Link>
      <Link :href="route('pedidos.index')" class="bn-item" :class="{ active: isActive('pedidos.') }">
        <i class="bi bi-bag-fill bn-icon"></i>
        <span class="bn-label">Pedidos</span>
      </Link>
      <Link :href="route('entregas.index')" class="bn-item" :class="{ active: isActive('entregas.') }">
        <i class="bi bi-truck bn-icon"></i>
        <span class="bn-label">Entregas</span>
      </Link>
    </nav>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const userMenuOpen = ref(false);
const page = usePage();

const initials = computed(() => {
  const name = page.props.auth?.user?.name || '';
  return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase();
});

function isActive(prefix) {
  const url = page.url || '';
  if (prefix === 'dashboard') return url === '/dashboard';
  return url.startsWith('/' + prefix.split('.')[0]);
}

function logout() {
  userMenuOpen.value = false;
  router.post(route('logout'));
}
</script>

<style>
:root {
  --primary: #7c3aed;
  --primary-dark: #6d28d9;
  --primary-light: #a78bfa;
  --primary-bg: #f5f3ff;
  --sidebar-width: 240px;
  --bottom-nav-h: 64px;
}

* { font-family: 'Inter', sans-serif; }
body { background: #f3f0ff; min-height: 100vh; }

/* ══════════════════════════
   DESKTOP SIDEBAR
══════════════════════════ */
.sidebar {
  width: var(--sidebar-width);
  min-height: 100vh;
  background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
  position: fixed;
  top: 0; left: 0;
  z-index: 1040;
  display: flex;
  flex-direction: column;
}
.sidebar .brand {
  padding: 1.5rem 1rem 1rem;
  text-align: center;
  border-bottom: 1px solid rgba(255,255,255,.15);
}
.sidebar .brand h4 { color: #fff; font-weight: 800; margin: 0; font-size: 1.15rem; }
.sidebar .brand small { color: rgba(255,255,255,.6); font-size: .72rem; }

.sidebar .nav-link {
  color: rgba(255,255,255,.75);
  padding: .65rem 1.25rem;
  font-size: .88rem;
  font-weight: 500;
  border-radius: 8px;
  margin: 2px 10px;
  transition: all .15s;
  text-decoration: none;
  display: block;
}
.sidebar .nav-link:hover,
.sidebar .nav-link.active {
  color: #fff;
  background: rgba(255,255,255,.15);
}
.sidebar .nav-link i { width: 24px; text-align: center; margin-right: 8px; }

.nav-link-new {
  background: rgba(255,255,255,.12) !important;
  color: #fff !important;
  border: 1px solid rgba(255,255,255,.25) !important;
  font-weight: 600 !important;
  letter-spacing: .2px;
}
.nav-link-new:hover { background: rgba(255,255,255,.22) !important; }

.sidebar-footer {
  margin-top: auto;
  padding: 1rem;
  border-top: 1px solid rgba(255,255,255,.15);
}
.sidebar-footer .user-info {
  color: rgba(255,255,255,.8);
  font-size: .8rem;
  margin-bottom: .5rem;
  display: flex;
  align-items: center;
  gap: .5rem;
}
.sidebar-footer .btn-logout {
  background: rgba(255,255,255,.12);
  color: rgba(255,255,255,.85);
  border: none;
  border-radius: 8px;
  padding: .45rem .6rem;
  font-size: .82rem;
  font-weight: 500;
  cursor: pointer;
  transition: background .15s;
}
.sidebar-footer .btn-logout:hover { background: rgba(255,255,255,.22); color: #fff; }

/* ══════════════════════════
   MAIN CONTENT
══════════════════════════ */
.main-content {
  margin-left: var(--sidebar-width);
  padding: 2rem;
  min-height: 100vh;
}

/* ══════════════════════════
   FLASH TOAST
══════════════════════════ */
.flash-toast {
  position: fixed;
  top: 1rem; right: 1rem; left: auto;
  z-index: 9999;
  padding: .75rem 1.25rem;
  border-radius: 12px;
  font-size: .87rem;
  font-weight: 500;
  box-shadow: 0 4px 20px rgba(0,0,0,.15);
  animation: slideInRight .25s ease;
  max-width: 380px;
}
.flash-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.flash-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
@keyframes slideInRight {
  from { opacity: 0; transform: translateX(20px); }
  to   { opacity: 1; transform: translateX(0); }
}

/* ══════════════════════════
   MOBILE TOP BAR
══════════════════════════ */
.mobile-topbar {
  display: none;
  position: fixed; top: 0; left: 0; right: 0;
  z-index: 1050;
}
.mobile-topbar-inner {
  background: var(--primary);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: .75rem 1rem;
  /* safe area top (notch) */
  padding-top: calc(.75rem + env(safe-area-inset-top));
}
.mobile-brand { color: #fff; font-weight: 800; font-size: 1.05rem; }
.mobile-topbar-actions { display: flex; align-items: center; gap: .6rem; }

.mobile-fab-mini {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: rgba(255,255,255,.2);
  color: #fff;
  display: flex; align-items: center; justify-content: center;
  text-decoration: none;
  font-size: 1.1rem;
  transition: background .15s;
}
.mobile-fab-mini:hover, .mobile-fab-mini:active { background: rgba(255,255,255,.35); color: #fff; }

.mobile-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: rgba(255,255,255,.2);
  color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: .78rem;
  font-weight: 700;
  cursor: pointer;
  border: 2px solid rgba(255,255,255,.4);
  user-select: none;
}

/* User dropdown menu */
.mobile-user-menu {
  position: absolute;
  top: 100%; right: .75rem;
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 8px 32px rgba(0,0,0,.18);
  min-width: 220px;
  z-index: 1060;
  overflow: hidden;
  animation: fadeDown .15s ease;
}
@keyframes fadeDown {
  from { opacity: 0; transform: translateY(-8px); }
  to   { opacity: 1; transform: translateY(0); }
}
.mum-user {
  display: flex; align-items: center; gap: .75rem;
  padding: .9rem 1rem;
  border-bottom: 1px solid #f3f4f6;
}
.mum-avatar {
  width: 38px; height: 38px; border-radius: 50%;
  background: var(--primary); color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: .78rem; font-weight: 700;
  flex-shrink: 0;
}
.mum-item {
  display: block; width: 100%;
  padding: .75rem 1rem;
  font-size: .88rem; font-weight: 500;
  color: #374151;
  text-decoration: none;
  background: none; border: none; text-align: left;
  cursor: pointer;
  transition: background .1s;
}
.mum-item:hover { background: #f9fafb; color: var(--primary); }
.mum-logout { color: #dc2626; }
.mum-logout:hover { background: #fff5f5; color: #b91c1c; }

/* Overlay */
.overlay {
  display: none;
  position: fixed; inset: 0;
  background: rgba(0,0,0,.35);
  z-index: 1055;
}
.overlay.show { display: block; }

/* ══════════════════════════
   BOTTOM NAV (Mobile)
══════════════════════════ */
.bottom-nav {
  display: none;
  position: fixed;
  bottom: 0; left: 0; right: 0;
  height: var(--bottom-nav-h);
  /* safe area bottom (home indicator iPhone) */
  padding-bottom: env(safe-area-inset-bottom);
  background: #fff;
  box-shadow: 0 -2px 16px rgba(0,0,0,.1);
  z-index: 1040;
  align-items: center;
  justify-content: space-around;
}
.bn-item {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 2px;
  text-decoration: none;
  color: #9ca3af;
  padding: .4rem .25rem;
  min-width: 44px; /* touch target */
  transition: color .15s;
  position: relative;
}
.bn-item.active { color: var(--primary); }
.bn-item.active .bn-icon { transform: scale(1.1); }
.bn-icon { font-size: 1.35rem; display: block; transition: transform .15s; }
.bn-label { font-size: .6rem; font-weight: 600; letter-spacing: .3px; }

/* FAB (botão central) */
.bn-fab {
  width: 56px; height: 56px;
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: #fff;
  text-decoration: none;
  box-shadow: 0 4px 16px rgba(124,58,237,.45);
  margin-top: -20px; /* sobe acima da nav */
  flex-shrink: 0;
  transition: transform .15s, box-shadow .15s;
}
.bn-fab:hover, .bn-fab:active {
  transform: scale(1.08);
  box-shadow: 0 6px 20px rgba(124,58,237,.55);
  color: #fff;
}

/* ══════════════════════════
   RESPONSIVE BREAKPOINTS
══════════════════════════ */
@media (max-width: 991.98px) {
  .sidebar { display: none; }
  .mobile-topbar { display: block; }
  .bottom-nav { display: flex; }
  .main-content {
    margin-left: 0;
    /* top: altura da topbar (~56px + safe-area) */
    padding-top: calc(56px + env(safe-area-inset-top) + 1rem);
    /* bottom: altura da bottom-nav + safe-area + espaço */
    padding-bottom: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom) + 1rem);
    padding-left: .875rem;
    padding-right: .875rem;
  }
  /* Flash toast em mobile: top + safe area */
  .flash-toast {
    top: calc(56px + env(safe-area-inset-top) + .5rem);
    left: .75rem; right: .75rem;
    max-width: 100%;
  }
  /* Tabelas scrolláveis horizontalmente no mobile */
  .table-responsive { -webkit-overflow-scrolling: touch; }
  /* Cards sem sombra pesada no mobile */
  .card { box-shadow: 0 1px 3px rgba(0,0,0,.08); }
  /* Títulos de página menores */
  h2 { font-size: 1.3rem !important; }
  /* Botões com altura mínima para touch */
  .btn { min-height: 40px; }
  .btn-lg { min-height: 48px; }
}

/* iPhone com notch / Dynamic Island */
@supports (padding-top: env(safe-area-inset-top)) {
  .mobile-topbar-inner {
    padding-top: calc(.75rem + env(safe-area-inset-top));
  }
}

/* ══════════════════════════
   DESIGN TOKENS GERAIS
══════════════════════════ */
.card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 1px 4px rgba(124,58,237,.06);
}
.btn-primary { background: var(--primary); border-color: var(--primary); }
.btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
.btn-outline-primary { color: var(--primary); border-color: var(--primary); }
.btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
a { color: var(--primary); }
a:hover { color: var(--primary-dark); }
.form-control:focus, .form-select:focus {
  border-color: var(--primary-light);
  box-shadow: 0 0 0 .2rem rgba(124,58,237,.15);
}
.table th {
  font-size: .82rem;
  text-transform: uppercase;
  letter-spacing: .4px;
  color: #6b7280;
}

/* Stat Cards */
.stat-card { border-radius: 14px; padding: 1.25rem; color: #fff; position: relative; overflow: hidden; }
.stat-card .stat-icon { font-size: 2.5rem; opacity: .2; position: absolute; right: 12px; top: 12px; }
.stat-card .stat-value { font-size: 1.6rem; font-weight: 800; }
.stat-card .stat-label { font-size: .78rem; opacity: .85; }

/* Wizard cards */
.option-card {
  border: 2px solid #e5e7eb; border-radius: 14px; padding: 1rem;
  cursor: pointer; text-align: center; transition: all .15s;
  -webkit-tap-highlight-color: transparent;
}
.option-card:hover { border-color: var(--primary-light); background: #f5f3ff; }
.option-card.selected { border-color: var(--primary); background: #ede9fe; }
.option-icon { font-size: 2rem; margin-bottom: .3rem; }
.option-label { font-weight: 700; font-size: .95rem; }
.option-desc { font-size: .78rem; color: #6b7280; }

.sabor-chip {
  display: inline-flex; align-items: center; gap: 6px;
  border: 2px solid #e5e7eb; border-radius: 50px; padding: 6px 14px;
  font-size: .85rem; font-weight: 500; cursor: pointer; transition: all .15s;
  margin: 3px;
  -webkit-tap-highlight-color: transparent;
}
.sabor-chip:hover { border-color: var(--primary-light); background: #f5f3ff; }
.sabor-chip.selected { border-color: var(--primary); background: #ede9fe; color: var(--primary); }

/* Badges */
.badge-status-pendente   { background: #fef3c7; color: #92400e; }
.badge-status-confirmado { background: #dbeafe; color: #1e40af; }
.badge-status-aguardando { background: #ede9fe; color: #5b21b6; }
.badge-status-pronto     { background: #e0e7ff; color: #3730a3; }
.badge-status-entregue   { background: #d1fae5; color: #065f46; }
.badge-status-cancelado  { background: #fee2e2; color: #991b1b; }
</style>
