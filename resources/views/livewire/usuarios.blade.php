<div>
    <input wire:model="buscar" placeholder="Buscar">

    <input wire:model="nombre" placeholder="Nombre">
    <input wire:model="correo" placeholder="Correo">
    <input wire:model="rol" placeholder="Rol">
    <button wire:click="guardar">Guardar</button>

    <ul>
        @foreach($usuarios as $u)
            <li>{{ $u->name }} - {{ $u->rol }}</li>
        @endforeach
    </ul>
</div>
