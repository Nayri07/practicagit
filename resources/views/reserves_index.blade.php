@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Les meves reserves</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Ruta</th>
                    <th>Vehicle</th>
                    <th>Data i hora</th>
                    <th>Places reservades</th>
                    <th>Estat</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reserves as $reserva)
                    <tr>
                        <td>{{ $reserva->ruta->origin }} → {{ $reserva->ruta->destination }}</td>
                        <td>{{ $reserva->ruta->vehicle->nom ?? 'Sense vehicle' }}</td>
                        <td>{{ $reserva->ruta->date_time }}</td>
                        <td>{{ $reserva->places_reservades }}</td>
                        <td>{{ ucfirst($reserva->estat) }}</td>
                        <td>
                            @if($reserva->estat == 'pendent')
                                <form method="POST" action="{{ route('reserves.cancel', $reserva) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Segur que vols cancel·lar aquesta reserva?')">
                                        Cancel·lar
                                    </button>
                                </form>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Tornar</a>
</div>
@endsection
