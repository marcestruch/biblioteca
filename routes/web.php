<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');


Route::get('/juegos', function() {

    $juegos = [
        ["id" => 1, 
        "titulo" => "Minecraft",
        "precio" => 30,
        "oferta" => true],
        ["id" => 2, 
        "titulo" => "Kingdom Come Deliverance II",
        "precio" => 50,
        "oferta" => false],
        ["id" => 3, 
        "titulo" => "Metal Gear Solid",
        "precio" => 60,
        "oferta" => false],
        ["id" => 4, 
        "titulo" => "Expedition 33",
        "precio" => 35,
        "oferta" => true]
    ];

    return view('juegos.listado', compact('juegos'));
})->name('listado_juegos');

Route::get('/juegos/{id}', function($id) {

    $juegos = [
        ["id" => 1, 
        "titulo" => "Minecraft",
        "precio" => 30,
        "oferta" => true],
        ["id" => 2, 
        "titulo" => "Kingdom Come Deliverance II",
        "precio" => 50,
        "oferta" => false],
        ["id" => 3, 
        "titulo" => "Metal Gear Solid",
        "precio" => 60,
        "oferta" => false],
        ["id" => 4, 
        "titulo" => "Expedition 33",
        "precio" => 35,
        "oferta" => true]
    ];

    $juegoSeleccionado = null;
    
    foreach($juegos as $juego){
        if($juego["id"] == $id){
            $juegoSeleccionado = $juego;
            break;
        }
    }

    if(empty($juegoSeleccionado)){
        abort("404", "No se ha encontrado el juego");
    }

    return view('juegos.detalle')->with('juego', $juegoSeleccionado);
})->where('id', "[0-9]+")
  ->name('detalle_juego');



