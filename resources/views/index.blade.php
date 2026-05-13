@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Els meus vehicles</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('vehicles.create') }}" class="btn btn-primary mb-3">Crear vehicle</a>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Matrícula</th>
                    <th>Places</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->nom }}</td>
                        <td>{{ $vehicle->matricula }}</td>
                        <td>{{ $vehicle->places }}</td>
                        <td>
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-warning me-2">Editar</a>
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Vols eliminar aquest vehicle?')">
                                    Esborrar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Tornar</a>
</div>
@endsection
