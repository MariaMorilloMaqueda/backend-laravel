@extends('plantillas.privada')

@section('titulo', 'Detalles de la mascota')

@section('contenido')
    <h2>¡Mascota registrada exitosamente!</h2>
    <p>ID: {{ $mascota->id }}</p>
    <p>María Morillo</p>
@endsection