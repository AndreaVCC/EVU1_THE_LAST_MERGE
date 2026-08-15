@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-lg border-0" style="max-width: 460px; width: 100%; border-radius: 1rem;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 64px; height: 64px;">
                    <i class="bi bi-person-plus-fill fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1">Crear Cuenta</h3>
                <p class="text-muted small mb-0">Regístrate para gestionar tus proyectos</p>
            </div>

            <form action="/registro" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre completo</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                        <input type="text" name="nombre" value="{{ old('nombre') }}"
                               class="form-control @error('nombre') is-invalid @enderror"
                               placeholder="Nombre y apellido" required autofocus>
                    </div>
                    @error('nombre')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="correo" value="{{ old('correo') }}"
                               class="form-control @error('correo') is-invalid @enderror"
                               placeholder="tucorreo@ejemplo.com" required>
                    </div>
                    @error('correo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Clave</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-key"></i></span>
                        <input type="password" name="clave"
                               class="form-control @error('clave') is-invalid @enderror"
                               placeholder="Mínimo 8 caracteres" required>
                    </div>
                    @error('clave')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Confirmar clave</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-key-fill"></i></span>
                        <input type="password" name="clave_confirmation" class="form-control" placeholder="Repite tu clave" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Registrarme
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                ¿Ya tienes cuenta? <a href="/login" class="text-decoration-none fw-semibold">Inicia sesión aquí</a>
            </p>
        </div>
    </div>
</div>
@endsection
