<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
    <div class="sidebar-brand-icon rotate-n-15">
      <i class="fas fa-laugh-wink"></i>
    </div>
    <div class="sidebar-brand-text mx-3">SB Admin 2</div>
  </a>

  <hr class="sidebar-divider my-0">

  <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
    <a class="nav-link" href="{{ url('/') }}">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
  </li>

  <hr class="sidebar-divider">

  <div class="sidebar-heading">Módulos</div>

  <li class="nav-item {{ request()->is('products*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('products.index') }}">
      <i class="fas fa-fw fa-box"></i>
      <span>Productos</span>
    </a>
  </li>

  <li class="nav-item {{ request()->is('sellers*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sellers.index') }}">
      <i class="fas fa-fw fa-user-tie"></i><span>Vendedores</span>
    </a>
  </li>

  <li class="nav-item {{ request()->is('customers*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('customers.index') }}">
      <i class="fas fa-fw fa-users"></i><span>Clientes</span>
    </a>
  </li>

  <li class="nav-item {{ request()->is('sales*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.index') }}">
      <i class="fas fa-fw fa-file-invoice-dollar"></i><span>Ventas</span>
    </a>
  </li>

  <hr class="sidebar-divider d-none d-md-block">
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>
</ul>
