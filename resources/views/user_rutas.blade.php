@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Les meves rutes</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('rutes.create') }}" class="btn btn-primary mb-3">Crear nova ruta</a>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Data i hora</th>
                    <th>Origen</th>
                    <th>Destí</th>
                    <th>Places</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rutes as $ruta)
                    <tr>
                        <td>{{ $ruta->date_time }}</td>
                        <td>{{ $ruta->origin }}</td>
                        <td>{{ $ruta->destination }}</td>
                        <td>{{ $ruta->seats_available }}/{{ $ruta->seats }}</td>
                        <td>
                            <a href="{{ route('rutes.edit', $ruta) }}" class="btn btn-sm btn-warning me-1">Editar</a>

                            <form method="POST" action="{{ route('rutes.destroy', $ruta) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger me-1" onclick="return confirm('Segur que vols eliminar-la?')">Eliminar</button>
                            </form>

                            <a href="{{ route('reserves.manage', $ruta) }}" class="btn btn-sm btn-info">Veure reserves</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Tornar</a>
</div>
@endsection
