<!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
<div class="sidebar-wrapper" id="sidebar">
  <!-- Brand Logo / Identity -->
  <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
    <i class="bi bi-asterisk"></i>
    <span>Admin Adventure Shop</span>
  </a>

  <!-- Navigation Menu -->
  <div class="flex-grow-1 overflow-y-auto">
    <!-- Group: Menu -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Menu</div>
      <!-- dashboard -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.dashboard') }}"
            class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" id="menu-overview"
            title="Overview">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
          </a>
        </li>
      </ul>

      <!-- data produk -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.produk.index') }}"
            class="sidebar-menu-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" id="menu-produk"
            title="Data Produk">
            <i class="bi bi-box-seam"></i>
            <span>Data Produk</span>
          </a>
        </li>
      </ul>

    </div>
  </div>

  <!-- Sidebar Profile Card (Dynamic Footer) -->
  <div class="sidebar-profile">
    <img src="{{ asset('assetsAdmin/images/kirei.png') }}" alt="Administrator" class="sidebar-profile-img"
      onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
    <div class="sidebar-profile-info">
      <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
      <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
    </div>
  </div>
</div>
<!-- ==========================================
         END: Sidebar Component
         ========================================== -->