@extends('app')

@section('content')
<div class="container mt-5" style="max-width: 700px;">
    <h1 class="mb-4 text-center">Crear ruta</h1>

    <form method="POST" action="{{ route('rutes.store') }}">
        @csrf

        <div class="mb-3">
            <label for="date_time" class="form-label">Data i hora</label>
            <input type="datetime-local" name="date_time" id="date_time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="origin" class="form-label">Origen</label>
            <input type="text" name="origin" id="origin" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="destination" class="form-label">Destí</label>
            <input type="text" name="destination" id="destination" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="vehicle_id" class="form-label">Vehicle</label>
            <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->nom }} ({{ $vehicle->matricula }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="seats" class="form-label">Places</label>
            <input type="number" name="seats" id="seats" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Preu (opcional)</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripció</label>
            <textarea name="description" id="description" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Guardar</button>
    </form>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3 w-100">Cancel·lar</a>
</div>
@endsection
