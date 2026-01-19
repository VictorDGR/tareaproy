<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;

class Usuarios extends Component
{
    public $nombre;
    public $correo;
    public $rol;
    public $buscar = '';

    protected $rules = [
        'nombre' => 'required',
        'correo' => 'required|email',
        'rol' => 'required'
    ];

    public function guardar()
    {
        $this->validate();
        User::create([
            'name' => $this->nombre,
            'email' => $this->correo,
            'password' => bcrypt('12345678'),
            'rol' => $this->rol
        ]);
        $this->limpiar();
    }

    public function limpiar()
    {
        $this->nombre = '';
        $this->correo = '';
        $this->rol = '';
    }

    public function render()
    {
        return view('livewire.usuarios', [
            'usuarios' => User::where('name', 'like', "%{$this->buscar}%")->get()
        ]);
    }
}
