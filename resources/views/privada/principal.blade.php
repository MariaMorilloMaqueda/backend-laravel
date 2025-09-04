@extends('plantillas.privada')

@section('titulo', 'Página privada')

@section('contenido')
    @auth
    <H2>Bienvenido {{ Auth::user()->name}} a la página principal de la zona PRIVADA.</H2>

        <A href="{{ route('zonapublica') }}">Ve a la zona pública</A><BR>
        <A href="{{ route('logout') }}">Cierra sesión.</A></BR>
        
        <h1>Mis mascotas</h1>
        <A href="{{ route('nuevamascotaMMM') }}">Registra una nueva mascota</A><BR><BR>
        
        @if ($mascotasMMM->isEmpty())
            <p>No hay mascotas disponibles.</p>
        @else
            <table border="1">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Tipo</th>
                        <th>Me gusta</th>
                        <th>Pública</th>
                        <th>Propietario</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mascotasMMM as $mascota)
                        <tr>
                            <td>{{ $mascota->id }}</td>
                            <td>{{ $mascota->nombre }}</td>
                            <td>{{ $mascota->descripcion }}</td>
                            <td>{{ $mascota->tipo }}</td>
                            <td>{{ $mascota->megusta }}</td>
                            <td>{{ $mascota->publica }}</td>
                            <td>{{ $mascota->user->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table><br>
        @endif
    @endauth
@endsection