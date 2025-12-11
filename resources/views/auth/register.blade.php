<x-guest-layout>
    <div class="col-lg-5 col-md-7 col-sm-9">
        <div class="card form-card">
            <div class="card-header text-center py-4" style="background-color: var(--sidebar-bg); color: #fff; border-radius: 12px 12px 0 0;">
                <h4 class="mb-0">
                    <i class="bi bi-egg-fried" style="color: var(--theme-color);"></i>
                    Daftar Akun Resep Gue
                </h4>
            </div>

            <div class="card-body p-4 p-md-5">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus autocomplete="name">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Daftar
                        </button>
                    </div>

                    <hr class="my-4">

                    <div class="text-center">
                        <a class="text-muted text-decoration-none" href="{{ route('login') }}">
                            Sudah punya akun? Masuk
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>