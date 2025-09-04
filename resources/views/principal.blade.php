@extends('plantillas.base')

@section('titulo', 'Página principal')

@section('contenido')
    <h2>Bienvenido a la página principal PÚBLICA.</h2>

    @auth
        Estás autenticado, puedes ir a ...
        <a href="{{ route('zonaprivada') }}">tu zona privada</a><br>
    @endauth

    @guest
        No estás autenticado, por favor ...
        <a href="{{ route('formlogin') }}">inicia sesión.</a><br>
    @endguest

    <h1>Listado de Mascotas Públicas</h1>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if ($mascotasMMM->isEmpty())
        <p>No hay mascotas públicas disponibles.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th>Me gusta</th>
                    <th>Propietario</th>
                    <th>Votar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mascotasMMM as $mascota)
                    @if ($mascota->publica == 'Si')
                        <tr>
                            <td>{{ $mascota->id }}</td>
                            <td>{{ $mascota->nombre }}</td>
                            <td>{{ $mascota->descripcion }}</td>
                            <td>{{ $mascota->tipo }}</td>
                            <td>{{ $mascota->megusta }}</td>
                            <td>{{ $mascota->user->name }}</td>
                            <td>
                                <form action="{{ route('votar', ['id' => $mascota->id]) }}" method="post">
                                    @csrf
                                    <button type="submit">Votar!</button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif
@endsection