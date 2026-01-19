<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tarea;

class Tareas extends Component
{
    public $titulo;
    public $descripcion;
    public $id_tarea;

    protected $rules = [
        'titulo' => 'required'
    ];

    public function guardar()
    {
        $this->validate();
        Tarea::create([
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion
        ]);
        $this->limpiar();
    }

    public function editar($id)
    {
        $t = Tarea::find($id);
        $this->id_tarea = $t->id;
        $this->titulo = $t->titulo;
        $this->descripcion = $t->descripcion;
    }

    public function actualizar()
    {
        Tarea::where('id', $this->id_tarea)->update([
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion
        ]);
        $this->limpiar();
    }

    public function eliminar($id)
    {
        Tarea::destroy($id);
    }

    public function completar($id)
    {
        $t = Tarea::find($id);
        $t->completado = !$t->completado;
        $t->save();
    }

    public function limpiar()
    {
        $this->titulo = '';
        $this->descripcion = '';
        $this->id_tarea = null;
    }

    public function render()
    {
        return view('livewire.tareas', [
            'tareas' => Tarea::all()
        ]);
    }
}
