@extends('app')

@section('content')
<div class="container mt-5 text-center">
    <h1 class="mb-3">Verifica el teu correu electrònic</h1>
    <p>Abans de continuar, revisa el teu correu per l'enllaç de verificació.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary mt-3">Reenviar correu de verificació</button>
    </form>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3 d-block">Tornar al Home</a>
</div>
@endsection
