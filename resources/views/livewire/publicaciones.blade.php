<div>
    <h3>Crear Publicación</h3>
    <input type="text" wire:model="titulo" placeholder="Título">
    <textarea wire:model="contenido" placeholder="Contenido"></textarea>
    <button wire:click="guardar">Guardar</button>

    <hr>

    <h3>Publicaciones</h3>
    @foreach($publicaciones as $p)
        <div style="border:1px solid #000; padding:5px; margin-bottom:10px;">
            <strong>{{ $p->titulo }}</strong>
            <p>{{ $p->contenido }}</p>

            <div style="margin-left:20px;">
                <h4>Comentarios</h4>
                @foreach($p->comentarios as $c)
                    <p>- {{ $c->texto }}</p>
                @endforeach

                <input type="text" wire:model="comentario.{{ $p->id }}" placeholder="Agregar comentario">
                <button wire:click="comentar({{ $p->id }})">Comentar</button>
            </div>
        </div>
    @endforeach
</div>
