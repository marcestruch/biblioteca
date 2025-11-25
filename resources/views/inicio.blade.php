@extends('plantilla')

@section('titulo', 'Inicio')

@section('contenido')
<div class="container hero text-center">
  <h1 class="fw-bold mb-4">Tu biblioteca personal de videojuegos, organizada</h1>
  <p class="lead text-muted mb-4">Gestiona tus videojuegos de forma minimalista, clara y eficiente. Añade, consulta y clasifica tus videojuegos.</p>

  <a href="{{ route('listado_juegos')}}" class="btn btn-dark px-4 py-2">Ver mis juegos</a>
</div>
@endsection