@extends('app')

@section('content')
<div class="container mt-5" style="max-width: 800px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title mb-4 text-center">Mi Perfil</h1>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row g-4">
                <div class="col-md-4 text-center">
                    @if($usuario->foto)
                        <img src="{{ asset('storage/'.$usuario->foto) }}" class="img-fluid rounded-circle mb-3" style="max-width:150px;">
                    @else
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width:150px; height:150px;">
                            <span class="text-muted">Sin foto</span>
                        </div>
                    @endif

                    <p><strong>Correo:</strong><br>{{ $usuario->email }}</p>
                    <p>
                        <strong>Estado de cuenta:</strong><br>
                        @if ($usuario->email_verified_at)
                            <span class="text-success">✔️ Verificada</span>
                        @else
                            <span class="text-danger">❌ No verificada</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-8">
                    <form action="{{ route('perfil.actualizar') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $usuario->nombre }}">
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control" value="{{ $usuario->telefono }}">
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto de perfil</label>
                            <input type="file" name="foto" id="foto" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
                    </form>
                </div>
            </div>

            <a href="{{ route('home') }}" class="btn btn-secondary mt-4 w-100">Volver al Home</a>
        </div>
    </div>
</div>
@endsection
