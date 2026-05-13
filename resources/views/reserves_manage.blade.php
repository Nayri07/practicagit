@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Reserves per la ruta {{ $ruta->origin }} → {{ $ruta->destination }} ({{ $ruta->date_time }})</h1>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Usuari</th>
                    <th>Places reservades</th>
                    <th>Estat</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reserves as $reserva)
                    <tr>
                        <td>{{ $reserva->usuari->nombre }}</td>
                        <td>{{ $reserva->places_reservades }}</td>
                        <td>{{ ucfirst($reserva->estat) }}</td>
                        <td>
                            @if($reserva->estat == 'pendent')
                                <form action="{{ route('reserves.accept', $reserva) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Acceptar</button>
                                </form>

                                <form action="{{ route('reserves.reject', $reserva) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Rebutjar</button>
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
