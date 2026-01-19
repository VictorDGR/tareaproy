<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Publicacion;
use App\Models\Comentario;

class Publicaciones extends Component
{
    public $titulo;
    public $contenido;
    public $comentario = [];

    public function guardar()
    {
        Publicacion::create([
            'titulo' => $this->titulo,
            'contenido' => $this->contenido
        ]);
        $this->titulo = '';
        $this->contenido = '';
    }

    public function comentar($id)
    {
        Comentario::create([
            'publicacion_id' => $id,
            'texto' => $this->comentario[$id]
        ]);
        $this->comentario[$id] = '';
    }

    public function render()
    {
        return view('livewire.publicaciones', [
            'publicaciones' => Publicacion::with('comentarios')->get()
        ]);
    }
}
