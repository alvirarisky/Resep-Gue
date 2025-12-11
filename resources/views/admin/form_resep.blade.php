<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Resep - Resep Gue</title>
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
                    <a class="nav-link" href="{{ route('admin.dashboard') }}"> <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('resep.create') }}"> <i class="bi bi-plus-circle-fill"></i> Tambah Resep
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('galeri') }}">
                        <i class="bi bi-eye-fill"></i> Lihat Galeri
                    </a>
                </li>
                <li class="nav-item mt-auto">
                    <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                </li>
            </ul>
        </nav>

        {{-- KONTEN UTAMA --}}
        <main class="main-content">
            
            <div class="page-header">
                <h1>{{ isset($recipe) ? 'Edit Resep: ' . $recipe->nama_masakan : 'Formulir Resep Baru' }}</h1>
            </div>

            <div class="card form-card">
                <div class="card-header">
                    Detail Resep Makanan
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    {{-- Form dinamis untuk CREATE atau UPDATE --}}
                    <form action="{{ isset($recipe) ? route('resep.update', $recipe->id) : route('resep.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        @if(isset($recipe))
                            @method('PUT')
                        @endif

                        {{-- Tampilkan Error Validation --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_masakan" class="form-label">Nama Masakan</label>
                                <input type="text" class="form-control" id="nama_masakan" name="nama_masakan" 
                                    value="{{ old('nama_masakan', $recipe->nama_masakan ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="kategori" class="form-label">Kategori</label>
                                <select class="form-select" id="kategori" name="kategori">
                                    @php $selected_kategori = old('kategori', $recipe->kategori ?? 'Sarapan'); @endphp
                                    <option value="Sarapan" {{ $selected_kategori == 'Sarapan' ? 'selected' : '' }}>Sarapan</option>
                                    <option value="Lauk Utama" {{ $selected_kategori == 'Lauk Utama' ? 'selected' : '' }}>Lauk Utama</option>
                                    <option value="Dessert" {{ $selected_kategori == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="bahan" class="form-label">Bahan-bahan</label>
                                <textarea class="form-control" id="bahan" name="bahan_bahan" rows="5" 
                                    placeholder="Satu bahan per baris...">{{ old('bahan_bahan', $recipe->bahan_bahan ?? '') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="cara_membuat" class="form-label">Cara Membuat</label>
                                <textarea class="form-control" id="cara_membuat" name="cara_membuat" rows="7" 
                                    placeholder="Satu langkah per baris...">{{ old('cara_membuat', $recipe->cara_membuat ?? '') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label">Upload Foto {{ isset($recipe) ? '(Biarkan kosong jika tidak ingin mengganti)' : '' }}</label>
                                <input class="form-control" type="file" id="foto" name="foto">
                                @if (isset($recipe) && $recipe->foto)
                                    <small class="form-text text-muted mt-2">Foto saat ini: <a href="{{ asset('storage/' . $recipe->foto) }}" target="_blank">Lihat</a></small>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="text-end">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg me-2">Batal</a>
                            <button type="submit" class="btn btn-primary btn-lg">{{ isset($recipe) ? 'Update Resep' : 'Simpan Resep' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>