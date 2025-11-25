@extends('plantilla')

@section('titulo', 'Error 404')

@section('contenido')
<div class="container text-center py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="display-1 fw-bold text-danger mb-3">404</div>
            <h2 class="mb-3">¡Vaya! Página no encontrada</h2>
            <p class="lead mb-4">Lo sentimos, la página que estás buscando no existe o ha sido movida.</p>
            <a href="{{ route('inicio') }}" class="btn btn-primary px-4 py-2">Volver al Inicio</a>
        </div>
    </div>
</div>
@endsection
