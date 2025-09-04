@extends('plantillas.privada')

@section('titulo', 'Registrar una mascota')

@section('contenido')
    
    <h2>Registra una mascota</h2>

    @if ($errors->any())
        <H3>Se han producido errores en el formulario:</H3>
        <UL>
            @foreach ($errors->all() as $error)
                <LI>{{ $error }}</LI>
            @endforeach
        </UL>
    @endif

    <form class="formulario" action="{{ route('nuevamascotaMMM') }}" method="post">
        @csrf
        <label>Nombre: <input type="text" name="nombre" id=""></label><br>
        <label>Descripción: <textarea name="descripcion" id=""></textarea></label><br>
        <label> Tipo:
            <select name="tipo" id="">
                <option>Perro</option>
                <option>Gato</option>
                <option>Pájaro</option>
                <option>Dragón</option>
                <option>Conejo</option>
                <option>Hamster</option>
                <option>Tortuga</option>
                <option>Pez</option>
                <option>Serpiente</option>
            </select>
        </label><br>
        <label> Pública:
            <select name="publica" id="">
                <option>Si</option>
                <option>No</option>
            </select>
        </label><br>
        <input type="submit" value="Crear">
    </form>
    <br>
    <p>Volver a <a href="{{ route('zonaprivada') }}">la zona privada</a></p>
@endsection