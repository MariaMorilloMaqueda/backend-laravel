@extends('plantillas.base')

@section('titulo', 'Votación realizada')

@section('contenido')

    <h4>Votación realizada correctamente para la mascota {{ $mascota->id }}</h4>
    <p>Me gustas actuales: {{$mascota->megusta}}</p>

@endsection