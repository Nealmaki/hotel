<x-layouts.app titulo="Editar habitación {{ $habitacion->numero }}">
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/habitaciones/{{ $habitacion->id }}" method="post">
        @csrf
        @method('PUT')

        <label for="numero">Número:</label>
        <input type="text" name="numero" id="numero" value="{{ old('numero', $habitacion->numero) }}">

        <label for="planta">Planta:</label>
        <input type="text" name="planta" id="planta" value="{{ old('planta', $habitacion->planta) }}">

        <label for="tipo">Tipo:</label>
        <input type="text" name="tipo" id="tipo" value="{{ old('tipo', $habitacion->tipo) }}">

        <label for="precio_noche">Precio por noche:</label>
        <input type="text" name="precio_noche" id="precio_noche" value="{{ old('precio_noche', $habitacion->precio_noche) }}">

        <button type="submit">Guardar cambios</button>
    </form>
</x-layouts.app>
