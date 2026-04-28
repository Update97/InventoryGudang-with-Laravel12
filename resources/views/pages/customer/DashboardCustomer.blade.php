<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Customer Page</title>
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/customer.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</head>

<body>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <header class="navbar">
        <div class="container-nav">
            <h1 class="logo"><i class="fa fa-shopping-cart"></i>ElektroniKu</h1>

            <nav class="nav-links">
                <a href="#" class="nav-item">BERANDA</a>
                <a href="#" class="nav-item">TENTANG KAMI</a>

                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button">
                        KATEGORI
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Elektronik</a></li>
                        <li><a class="dropdown-item" href="#">Rumah Tangga</a></li>
                    </ul>
                </div>

                <a href="#" class="nav-item">KONTAK</a>

                <div class="user-menu-container">
                    <button class="user-btn">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ Auth::user()->name ?? 'Guest' }}</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
                    </button>
                    <div class="user-dropdown-content shadow">
                        <div class="dropdown-header-custom">
                            <small class="text-muted">Selamat Datang,</small>
                            <p class="m-0 fw-bold text-dark">{{ Auth::user()->name ?? 'Guest' }}</p>
                        </div>
                        <hr class="my-1">
                        <a href="#"><i class="bi bi-person me-2"></i>Profil Saya</a>
                        <a href="#"><i class="bi bi-bag-check me-2"></i>Pesanan Saya</a>
                        <hr class="my-1">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-link">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div class="container main-layout">
        <main class="content">
            <div class="section-header">
                <h2>Daftar Produk Terbaru</h2>
                <p>Temukan kebutuhanmu di katalog kami di sini</p>
            </div>

            <div class="product-grid">
                @forelse ($data_produk as $item)
                    <article class="product-card">
                        <div class="product-image">
                            @if ($item->gambar)
                                {{-- get data foto --}}
                                <img src="{{ asset('storage/gambar/' . $item->gambar) }}"
                                    alt="{{ $item->nama_produk }}">
                            @else
                                <img src="https://via.placeholder.com/300?text=No+Image" alt="No Image">
                            @endif
                        </div>

                        <div class="product-info">
                            <span
                                style="font-size: 11px; color: #007bff; font-weight: bold; text-transform: uppercase;">
                                {{ $item->nama_kategori }}
                            </span>


                            <h4 class="product-name">{{ $item->nama_produk }}</h4>
                            <span>Kategori :</span>

                            <p class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>

                            <div class="product-actions">
                                <a href="/product/{{ $item->id_produk }}" class="btn-buy"
                                    style="text-decoration: none; text-align: center; display: block;">
                                    Detail Produk
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                        <p class="text-muted">Data produk tidak ditemukan.</p>
                    </div>
                @endforelse
            </div>
        </main>
    </div>

</body>

</html>
