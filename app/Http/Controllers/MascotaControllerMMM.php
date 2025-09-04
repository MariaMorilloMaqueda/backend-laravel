<?php

namespace App\Http\Controllers;

use App\Models\MascotaMMM;
use Illuminate\Http\Request;

class MascotaControllerMMM extends Controller
{
    public function mostrarFormRegistro() {
        return view('privada.formmascotasMMM');
    }
    public function registrar (Request $request) {
        // 1º Validación de datos --> Validador de Laravel
        $datos = $request->validate(
            [
                'nombre' => 'required|string|min:4|max:50',
                'descripcion' => 'required|string|max:250',
                'tipo' => 'required|in:Perro,Gato,Pájaro,Dragón,Conejo,Hamster,Tortuga,Pez,Serpiente',
                'publica' => 'required|in:Si,No',
            ]
        );
        // 2º Modificamos el modelo --> Eloquent

        //$mascota = MascotaMMM::create(['user_id' => auth()->id(), 'nombre' => $datos['nombre'], 'descripcion' => $datos['descripcion'], 'tipo' => $datos['tipo'],'publica' => $datos['publica']]);

        // Mejor opción
        if ($datos) {
            $mascota = new MascotaMMM();
            $mascota->nombre = $request->nombre;
            $mascota->publica = 'No';
            $mascota->descripcion = $request->descripcion;
            $mascota->tipo = $request->tipo;
            $mascota->user_id = auth()->id();
            $mascota->save();
        }

        // 3º Generamos la vista --> Blade
        return view('privada.mascotaCreada', [
            'mascota' => $mascota,
            'usuario' => auth()->user()
        ]);
    }

    public function votar ($id) {
        $mascota = MascotaMMM::findOrFail($id);

        if ($mascota->user_id == auth()->id()) {
            return redirect()->back()->with('error','No puedes votar por tu propia mascota.');
        }

        $mascota->increment('megusta');

        return view('votacionRealizada', [
            'mascota' => $mascota,
            'usuario' => auth()->user()
        ]);
    }
}
