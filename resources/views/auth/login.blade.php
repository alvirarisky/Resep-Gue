<x-guest-layout>
    <div class="col-lg-5 col-md-7 col-sm-9">
        <div class="card form-card">
            <div class="card-header text-center py-4" style="background-color: var(--sidebar-bg); color: #fff; border-radius: 12px 12px 0 0;">
                <h4 class="mb-0">
                    <i class="bi bi-egg-fried" style="color: var(--theme-color);"></i>
                    Masuk ke Resep Gue
                </h4>
            </div>

            <div class="card-body p-4 p-md-5">
                
                <x-auth-session-status class="mb-4" :status="session('status')" />
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                    </div>

                    <div class="form-check mb-4">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                        <label for="remember_me" class="form-check-label">Ingat Saya</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a class="text-sm text-muted text-decoration-none" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                        
                        <button type="submit" class="btn btn-primary btn-lg">
                            Masuk
                        </button>
                    </div>
                    
                    <hr class="my-4">

                    <div class="text-center">
                        @if (Route::has('register'))
                            <p class="mb-0 text-muted">Belum punya akun?</p>
                            <a class="btn btn-sm btn-outline-secondary mt-2" href="{{ route('register') }}">
                                Daftar Sekarang
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>