<div>
    <input wire:model="titulo" placeholder="Título">
    <textarea wire:model="descripcion" placeholder="Descripción"></textarea>

    @if($id_tarea)
        <button wire:click="actualizar">Actualizar</button>
    @else
        <button wire:click="guardar">Guardar</button>
    @endif

    <ul>
        @foreach($tareas as $t)
            <li>
                {{ $t->titulo }} @if($t->completado) ✔ @endif
                <button wire:click="completar({{ $t->id }})">✔</button>
                <button wire:click="editar({{ $t->id }})">Editar</button>
                <button wire:click="eliminar({{ $t->id }})">Eliminar</button>
            </li>
        @endforeach
    </ul>
</div>
