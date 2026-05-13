@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Editar vehicle</h1>

    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
        @csrf

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ $vehicle->nom }}" required>
        </div>

        <div class="mb-3">
            <label for="matricula" class="form-label">Matrícula</label>
            <input type="text" name="matricula" id="matricula" class="form-control" value="{{ $vehicle->matricula }}" required>
        </div>

        <div class="mb-3">
            <label for="places" class="form-label">Places</label>
            <input type="number" name="places" id="places" class="form-control" value="{{ $vehicle->places }}" required>
        </div>

        <div class="mb-3">
            <label for="model" class="form-label">Model</label>
            <input type="text" name="model" id="model" class="form-control" value="{{ $vehicle->model }}" required>
        </div>

        <div class="mb-3">
            <label for="any" class="form-label">Any</label>
            <input type="number" name="any" id="any" class="form-control" value="{{ $vehicle->any }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualitzar</button>
        <a href="{{ route('home') }}" class="btn btn-secondary">Tornar</a>
    </form>
</div>
@endsection
