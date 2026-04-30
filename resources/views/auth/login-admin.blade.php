@extends('layouts.bootstrap')

@section('title', 'Administrator Login')

@section('content')
    <div class="row justify-content-center pt-5">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4 text-center fw-bold">Administrator Login</h1>
                    <form method="post" action="{{ route('login.admin.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="login_id" class="form-label">Admin Login ID</label>
                            <input type="text"
                                   class="form-control @error('login_id') is-invalid @enderror"
                                   id="login_id" name="login_id"
                                   value="{{ old('login_id') }}"
                                   required autofocus>
                            @error('login_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required>
                                <button class="btn btn-outline-secondary" type="button" id="passwordToggle">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Sign in</button>
                    </form>
                    <p class="text-center text-secondary small mt-4 mb-0">
                        <a href="{{ route('home') }}" class="text-decoration-none">Back to portal</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('passwordToggle').addEventListener('click', function () {
            const passInput = document.getElementById('password');
            const icon = this.querySelector('i');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passInput.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
@endsection
