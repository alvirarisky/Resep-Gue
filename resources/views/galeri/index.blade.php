<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Resep Makanan & Masakan - Resep Gue</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-galeri.css') }}" />
</head>
<body>
    
    {{-- NAVIGASI ATAS MINIMALIS --}}
    <nav class="navbar navbar-expand-lg navbar-top">
        <div class="container-fluid">
            
            {{-- Form Cari Cepat di Navbar --}}
            <form class="d-flex ms-auto me-3" role="search" action="{{ route('galeri') }}" method="GET">
                <input class="form-control me-2" type="search" placeholder="Cari resep cepat..." aria-label="Search" name="search" value="{{ request('search') }}"/>
                <button class="btn btn-outline-success" type="submit">Cari</button>
            </form>

            @auth
                {{-- Jika user sudah login --}}
                <a href="{{ route('admin.dashboard') }}" class="btn btn-warning me-2 d-md-inline-block">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger d-md-inline-block" type="submit">Logout</button>
                </form>
                <a href="{{ route('resep.create') }}" class="btn btn-primary ms-2 d-md-inline-block">
                    <i class="bi bi-pencil-square"></i> Tulis Resep
                </a>
            @else
                {{-- Jika belum login --}}
                <a href="{{ route('login') }}" class="btn btn-outline-success me-2 d-md-inline-block" type="button">Masuk</a>
                
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-info me-2 d-md-inline-block" type="button">Daftar</a>
                @endif
            @endauth
        </div>
    </nav>
    
    {{-- MAIN LAYOUT: SIDEBAR + CONTENT --}}
    <div class="main-wrapper">
        <nav class="sidebar">
            {{-- BRANDING UTAMA DI SIDEBAR --}}
            <div class="sidebar-header">
                <i class="bi bi-egg-fried brand-icon"></i>
                <span class="brand-text">Resep Gue</span>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('galeri') }}">
                        <i class="bi bi-search"></i> Cari Resep
                    </a>
                </li>
            </ul>
            <hr />
            <ul class="nav flex-column">
                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-gear"></i> Admin Dashboard
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk/Login
                    </a>
                </li>
                @endauth
            </ul>
        </nav>
        
        <main class="content-area">
            {{-- Search Bar Utama (Besar) - DIPERBAIKI LOGIC PENCARIANNYA --}}
            <section class="main-search-bar">
                <form action="{{ route('galeri') }}" method="GET"> 
                    <div class="input-group">
                        <input type="text" class="form-control" 
                            placeholder="Cari resep, bahan, pengguna" 
                            aria-label="Cari resep"
                            name="search"
                            value="{{ request('search') }}"
                        />
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </form>
            </section>
            
            <section class="mb-5">
                <h2 class="section-title">
                    @if(request('search'))
                        Hasil Pencarian untuk: "{{ request('search') }}"
                    @else
                        Daftar Semua Resep
                    @endif
                </h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    
                    @forelse ($recipes as $recipe)
                        <div class="col">
                            {{-- PERBAIKAN: LINK DINAMIS KE HALAMAN DETAIL --}}
                            <a href="{{ route('resep.show', $recipe->id) }}" class="card recipe-card">
                                @if($recipe->foto)
                                    <img src="{{ asset('storage/' . $recipe->foto) }}" class="card-img-top" alt="{{ $recipe->nama_masakan }}" />
                                @else
                                    <img src="https://via.placeholder.com/300x180?text=Resep+Gue" class="card-img-top" alt="Placeholder" />
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $recipe->nama_masakan }}</h5>
                                    <p class="card-text">Kategori: {{ $recipe->kategori }}</p>
                                    <p class="card-text mt-1 text-xs text-muted">Dibuat pada: {{ $recipe->created_at->format('d M Y') }}</p>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 py-5 text-center bg-white rounded-lg shadow-sm">
                            <p class="text-lg text-gray-600">
                                @if(request('search'))
                                    Tidak ada resep yang cocok dengan kata kunci "{{ request('search') }}".
                                @else
                                    Belum ada resep yang diunggah.
                                @endif
                            </p>
                            @auth
                                <a href="{{ route('resep.create') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle"></i> Buat Resep Baru
                                </a>
                            @endauth
                        </div>
                    @endforelse

                </div>
            </section>
        </main>
    </div>

    {{-- FOOTER --}}
    <footer class="footer mt-auto">
        <div class="container">
            &copy; {{ date('Y') }} Resep Gue. ALVIRA RISKY YULIANTI (103062300065).
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>