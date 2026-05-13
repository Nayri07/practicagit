@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Bienvenido a CarShare</h1>
    <p class="lead">Has iniciado sesión correctamente.</p>

    <nav class="mb-4">
        <ul class="list-group">
            <li class="list-group-item">
                <a href="{{ route('perfil.mostrar') }}" class="text-decoration-none">Mi perfil</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('rutes.public') }}" class="text-decoration-none">Ver rutas disponibles</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('rutes.mis') }}" class="text-decoration-none">Mis rutas</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('rutes.create') }}" class="text-decoration-none">Ofertar una ruta</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('vehicles.index') }}" class="text-decoration-none">Mis vehículos</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('reserves.index') }}" class="text-decoration-none">Mis reservas</a>
            </li>
            <li class="list-group-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Cerrar sesión</button>
                </form>
            </li>
        </ul>
    </nav>
</div>
@endsection
