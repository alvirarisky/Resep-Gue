<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Resep: {{ $recipe->nama_masakan }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-galeri.css') }}" />
    <style>
        .recipe-detail-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .recipe-image {
            border-radius: 8px;
            height: 350px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    
    <div class="container">
        <div class="recipe-detail-container">
            
            <a href="{{ route('galeri') }}" class="btn btn-sm btn-outline-secondary mb-4">
                &larr; Kembali ke Galeri
            </a>

            <div class="row">
                <div class="col-md-6 mb-4">
                    @if($recipe->foto)
                        <img src="{{ asset('storage/' . $recipe->foto) }}" class="img-fluid recipe-image w-100" alt="{{ $recipe->nama_masakan }}" />
                    @else
                        <img src="https://via.placeholder.com/400x350?text=Foto+Resep" class="img-fluid recipe-image w-100" alt="Placeholder" />
                    @endif
                </div>

                <div class="col-md-6">
                    <h1 class="mb-3">{{ $recipe->nama_masakan }}</h1>
                    <span class="badge bg-primary fs-6 mb-3">{{ $recipe->kategori }}</span>

                    <p class="text-muted">Diunggah pada: {{ $recipe->created_at->format('d M Y') }}</p>

                    <h4 class="mt-4 border-bottom pb-2">Bahan-bahan</h4>
                    <pre style="white-space: pre-wrap; font-family: inherit;">{{ $recipe->bahan_bahan }}</pre>
                </div>
            </div>

            <div class="mt-5">
                <h4 class="border-bottom pb-2">Cara Membuat</h4>
                <pre style="white-space: pre-wrap; font-family: inherit;">{{ $recipe->cara_membuat }}</pre>
            </div>
            
        </div>
    </div>

    {{-- FOOTER MINIMALIS --}}
    <footer class="text-center mt-5 py-3 text-muted">
        &copy; {{ date('Y') }} Resep Gue.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>