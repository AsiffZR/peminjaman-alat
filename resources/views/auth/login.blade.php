@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card login-card">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="bi bi-tools" style="font-size: 3rem; color: #4e73df;"></i>
                            <h2 class="mt-3">Peminjaman Alat</h2>
                            <p class="text-muted">Silakan login untuk melanjutkan</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required value="{{ old('email') }}">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </form>

                        <hr>
                        <p class="text-center text-muted mb-0">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-bold">Daftar di sini</a>
                        </p>
                    </div>
                </div>

                <div class="text-center mt-4 text-white">
                    <p style="font-size: 0.9rem;">Demo Account:</p>
                    <small>Admin: admin@example.com | Pass: password</small><br>
                    <small>Petugas: petugas@example.com | Pass: password</small><br>
                    <small>Peminjam: peminjam@example.com | Pass: password</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
