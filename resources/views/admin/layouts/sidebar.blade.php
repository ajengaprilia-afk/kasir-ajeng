  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/admin/dashboard" class="brand-link">
      <span class="brand-mark"><i class="fas fa-cash-register"></i></span>
      <span class="brand-text">Kasir POS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
     

     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

          <li class="nav-item {{ request()->is('/') || request()->is('/admin/dashboard') ? 'active' : '' }}">
            <a href="/" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>Dashboard</p>
            </a>
          </li>

          @if(auth()->user()->role === 'admin')
          <li class="nav-item {{ request()->is('admin/user*') ? 'active' : '' }}">
            <a href="/admin/user" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Manajemen User</p>
            </a>
          </li>

          <li class="nav-item {{ request()->is('admin/kategori*') ? 'active' : '' }}">
            <a href="/admin/kategori" class="nav-link">
              <i class="nav-icon fas fa-tags"></i>
              <p>Kategori</p>
            </a>
          </li>

          <li class="nav-item {{ request()->is('admin/produk*') ? 'active' : '' }}">
            <a href="/admin/produk" class="nav-link">
              <i class="nav-icon fas fa-box"></i>
              <p>Produk</p>
            </a>
          </li>
          @endif

          <li class="nav-item {{ request()->is('admin/transaksi*') ? 'active' : '' }}">
            <a href="/admin/transaksi" class="nav-link">
              <i class="nav-icon fas fa-shopping-cart"></i>
              <p>Transaksi</p>
            </a>
          </li>

          @if(auth()->user()->role === 'admin')
          <li class="nav-item {{ request()->is('admin/laporan*') ? 'active' : '' }}">
            <a href="/admin/laporan" class="nav-link">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>Laporan</p>
            </a>
          </li>
          @endif

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <div class="content-wrapper">