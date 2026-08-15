@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%; border-radius: 1rem;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 64px; height: 64px;">
                    <i class="bi bi-lock-fill fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1">Iniciar Sesión</h3>
                <p class="text-muted small mb-0">Accede a tu cuenta de Tech Solutions</p>
            </div>

            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="correo" value="{{ old('correo') }}"
                               class="form-control @error('correo') is-invalid @enderror"
                               placeholder="tucorreo@ejemplo.com" required autofocus>
                    </div>
                    @error('correo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Clave</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-key"></i></span>
                        <input type="password" name="clave"
                               class="form-control @error('clave') is-invalid @enderror"
                               placeholder="••••••••" required>
                    </div>
                    @error('clave')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                ¿No tienes cuenta? <a href="/registro" class="text-decoration-none fw-semibold">Regístrate aquí</a>
            </p>
        </div>
    </div>
</div>
@endsection
