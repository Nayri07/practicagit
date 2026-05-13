@extends('app')

@section('content')
<div class="container mt-5" style="max-width: 500px;">
    <h1 class="mb-4 text-center">Iniciar Sesión</h1>

    <form action="{{ route('login.guardar') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control" required autofocus>
            @error('email')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required>
            @error('password')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Recordarme</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
    </form>

    <p class="mt-3 text-center">
        ¿No tienes cuenta? <a href="{{ route('registro.formulario') }}">Regístrate</a>
    </p>
</div>
@endsection
