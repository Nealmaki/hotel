<x-layouts.app titulo="Nueva reserva">
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/reservas" method="post">
        @csrf
        <label for="habitacion_id">Habitación:</label>
        <select name="habitacion_id" id="habitacion_id">
            <option value="">-- Seleccione habitación --</option>
            @foreach ($habitaciones as $hab)
                <option value="{{ $hab->id }}"
                    {{ old('habitacion_id', $habitacion_id_preseleccionada) == $hab->id ? 'selected' : '' }}>
                    Hab. {{ $hab->numero }} ({{ $hab->tipo }} - {{ $hab->precio_noche }} €/noche)
                </option>
            @endforeach
        </select>

        <label for="nom_cliente">Nombre del cliente:</label>
        <input type="text" name="nom_cliente" id="nom_cliente" value="{{ old('nom_cliente') }}">

        <label for="fecha_entrada">Fecha de entrada:</label>
        <input type="date" name="fecha_entrada" id="fecha_entrada"
               value="{{ old('fecha_entrada', $fecha_entrada_preseleccionada) }}">

        <label for="fecha_salida">Fecha de salida:</label>
        <input type="date" name="fecha_salida" id="fecha_salida"
               value="{{ old('fecha_salida', $fecha_salida_preseleccionada) }}">

        <button type="submit">Confirmar reserva</button>
    </form>
</x-layouts.app>
