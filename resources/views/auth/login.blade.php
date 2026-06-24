@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background: linear-gradient(135deg, #eef4ff, #f7f7f0 55%, #edf7f3);">
    <div class="card border-0 shadow-sm" style="width:min(100%, 430px); border-radius:.75rem;">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="bg-primary text-white fw-bold rounded-2 d-flex align-items-center justify-content-center" style="width:48px;height:48px;">W</div>
                <div>
                    <h1 class="h4 mb-0">Warehouse Management System</h1>
                    <small class="text-secondary">Masuk untuk mengelola aktivitas gudang</small>
                </div>
            </div>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" autofocus required>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="small text-decoration-none">Lupa Password</a>
                </div>
                <button class="btn btn-primary w-100" type="submit">
                    <i data-lucide="log-in"></i>
                    Login
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

