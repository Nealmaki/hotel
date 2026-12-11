<x-layouts.app titulo="Añadir habitacion">
     @if ($errors->any())
        <div>
            <p>Se han producido errores en el formulario:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="/habitaciones" method="post">
        @csrf
        <label for="numero">Número: </label>
        <input type="text" name="numero" id="numero" value="{{ old('numero')}}" >
         @error('numero')
            <p>{{ $message }}</p>
        @enderror
        <label for="planta">Planta: </label>
        <input type="text" name="planta" id="planta" value="{{old('planta')}}">
         @error('planta')
            <p>{{ $message }}</p>
        @enderror
        <label for="tipo">Tipo: </label>
        <input type="text" name="tipo" id="tipo" value="{{old('tipo')}}">
         @error('tipo')
            <p>{{ $message }}</p>
        @enderror
        <label for="precio_noche">Precio por noche: </label>
        <input type="text" name="precio_noche" id="precio_noche" value="{{old('precio_noche')}}">

        <button type="submit">Añadir habitación</button>
    </form>
</x-layouts.app>
