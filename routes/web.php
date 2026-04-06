<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('formulario');
});

Route::post('/procesar', function (Request $request) {

    $nombre = $request->input('nombre');
    $edad = $request->input('edad');

    if (!$nombre || !$edad) {
        return "Por favor, completa todos los campos";
    }

    if ($edad >= 18) {
        $mensaje = "Hola $nombre, eres mayor de edad";
    } else {
        $mensaje = "Hola $nombre, eres menor de edad";
    }

    return view('resultado', ['mensaje' => $mensaje]);
});