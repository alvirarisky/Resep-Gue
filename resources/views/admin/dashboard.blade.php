<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Resep Gue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style-admin.css') }}">
</head>
<body>

    <div class="wrapper">
        {{-- SIDEBAR --}}
        <nav class="sidebar">
            <a class="sidebar-brand" href="{{ route('galeri') }}">
                <i class="bi bi-egg-fried"></i> Resep Gue
            </a>

            <ul class="sidebar-nav nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('resep.create') }}">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Resep
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('galeri') }}">
                        <i class="bi bi-eye-fill"></i> Lihat Galeri
                    </a>
                </li>
                {{-- LOGOUT BUTTON --}}
                <li class="nav-item mt-auto"> 
                    <a class="nav-link" href="#" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>

        {{-- KONTEN UTAMA --}}
        <main class="main-content">
            
            <div class="page-header">
                <h1>Daftar Resep</h1>
                <a href="{{ route('resep.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle"></i> Tambah Resep Baru
                </a>
            </div>

            {{-- PESAN SUKSES/ERROR --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="content-card">
                
                {{-- PERBAIKAN: FORM PENCARIAN DI HUBUNGKAN KE ROUTE ADMIN.DASHBOARD --}}
                <form class="form-inline mb-4" action="{{ route('admin.dashboard') }}" method="GET">
                    <div class="input-group">
                        <input 
                            type="text" 
                            class="form-control" 
                            placeholder="Cari resep..."
                            name="search"
                            value="{{ request('search') }}"
                        >
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i> Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger" title="Hapus Pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Masakan</th>
                                <th>Kategori</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- LOOP DATA DARI DATABASE --}}
                            @forelse ($recipes as $recipe)
                                <tr>
                                    <td>
                                        @if($recipe->foto)
                                            <img src="{{ asset('storage/' . $recipe->foto) }}" alt="{{ $recipe->nama_masakan }}" class="img-thumbnail-table">
                                        @else
                                            <img src="https://via.placeholder.com/100x75?text=No+Foto" alt="No Foto" class="img-thumbnail-table">
                                        @endif
                                    </td>
                                    <td>{{ $recipe->nama_masakan }}</td>
                                    <td>{{ $recipe->kategori }}</td>
                                    <td class="text-center">
                                        {{-- TOMBOL EDIT --}}
                                        <a href="{{ route('resep.edit', $recipe->id) }}" class="btn btn-warning btn-sm me-2" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        {{-- TOMBOL HAPUS --}}
                                        <form action="{{ route('resep.destroy', $recipe->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus resep ini? Aksi tidak bisa dibatalkan!')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        @if(request('search'))
                                            Tidak ada resep yang cocok dengan kata kunci "{{ request('search') }}".
                                        @else
                                            Belum ada resep di database.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>