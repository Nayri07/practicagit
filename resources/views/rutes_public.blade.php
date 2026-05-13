@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Rutes disponibles</h1>

    <form method="GET" action="{{ route('rutes.search') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="origin" class="form-label">Origen</label>
            <input type="text" name="origin" id="origin" class="form-control" value="{{ request('origin') }}">
        </div>

        <div class="col-md-3">
            <label for="destination" class="form-label">Destí</label>
            <input type="text" name="destination" id="destination" class="form-control" value="{{ request('destination') }}">
        </div>

        <div class="col-md-2">
            <label for="start_date" class="form-label">Data inicial</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>

        <div class="col-md-2">
            <label for="end_date" class="form-label">Data final</label>
            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>

        <div class="col-md-2">
            <label for="min_seats" class="form-label">Places mínimes</label>
            <input type="number" name="min_seats" id="min_seats" class="form-control" min="1" value="{{ request('min_seats') }}">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Data i hora</th>
                    <th>Origen</th>
                    <th>Destí</th>
                    <th>Places disponibles</th>
                    <th>Reserva</th>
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
                            <form action="{{ route('reserves.store', $ruta) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="places_reservades" min="1" max="{{ $ruta->seats_available }}" class="form-control form-control-sm" required>
                                <button type="submit" class="btn btn-sm btn-success">Reservar</button>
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
