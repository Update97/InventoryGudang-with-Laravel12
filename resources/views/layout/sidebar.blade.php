<aside class="main-sidebar elevation-4" style="background-color: #000000 !important; color: white !important;">
    <a href="/dashboard" class="brand-link" style="border-bottom: 1px solid rgba(255,255,255,.2);">
        <i class="nav-icon fa-solid fa-shop"></i>
        <span class="brand-text font-weight-bold text-white">ELEKTRONIKU</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('dashboard.index') }}"
                        class="nav-link text-white {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header text-white-50 small font-weight-bold" style="padding: 1.5rem 1rem .5rem;">
                    DAFTAR DATA
                </li>
                {{-- garis bawah header --}}
                <hr style="border-top: 1px solid rgba(255,255,255,.2); margin: 10px 0;">
                <li class="nav-item">
                    <a href="{{ route('product.index') }}"
                        class="nav-link text-white {{ request()->routeIs('product.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Produk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gudang.index') }}"
                        class="nav-link text-white {{ request()->routeIs('gudang.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-building-columns"></i>
                        <p>Stok Gudang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kategori.index') }}"
                        class="nav-link text-white {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th-large"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('supplier.index') }}"
                        class="nav-link text-white {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-building-user"></i>
                        <p>Supplier</p>
                    </a>
                </li>
                {{-- garis bawah header --}}
                <hr style="border-top: 1px solid rgba(255,255,255,.2); margin: 10px 0;">

                @if (auth()->user()->role == 'admin')
                    <li class="nav-item">
                        <a href="{{ route('user.index') }}"
                            class="nav-link text-white {{ request()->routeIs('user.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user"></i>
                            <p>User</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('audit.index') }}"
                            class="nav-link text-white {{ request()->is('audit-log*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Audit Log</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('manage_ip.index') }}"
                            class="nav-link text-white {{ request()->routeIs('manage_ip.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-network-wired"></i>
                            <p>Manage IP</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>
