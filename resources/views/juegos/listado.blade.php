@extends('plantilla')
@section('titulo', 'Lista de juegos')

@section('contenido')
<div class="container my-5" style="max-width: 900px;">
  <h2 class="fw-bold mb-4">Mis juegos</h2>

  <div class="list-group">
        @forelse ($juegos as $juego)    
          <a href="{{ route('detalle_juego', $juego['id']) }}" class="list-group-item list-group-item-action book-card py-3 d-flex align-items-center">
            <img src="https://picsum.photos/120?random={{ $loop->iteration }}" class="thumb" alt="Portada juego">
            <div>
              <h5 class="mb-1 fw-semibold">{{ $juego['titulo'] }}</h5>
              <small class="text-muted">{{ $juego['precio'] }} €</small>
            </div>
          </a>
        @empty
            <h2 class="danger">No hay juegos</h2>
        @endforelse
  </div>

</div>
@endsection

