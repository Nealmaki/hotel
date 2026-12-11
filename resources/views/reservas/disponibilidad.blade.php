<x-layouts.app titulo="Consulta de disponibilidad">
    @if (!empty($errores))
        <div>
            <ul>
                @foreach ($errores as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/disponibilidad" method="get">
        <label for="fecha_entrada">Fecha de entrada:</label>
        <input type="date" name="fecha_entrada" id="fecha_entrada" value="{{ $fecha_entrada }}">

        <label for="fecha_salida">Fecha de salida:</label>
        <input type="date" name="fecha_salida" id="fecha_salida" value="{{ $fecha_salida }}">

        <button type="submit">Buscar habitaciones libres</button>
    </form>

    @if ($fecha_entrada && $fecha_salida && empty($errores))
        <h2>Habitaciones disponibles del {{ $fecha_entrada }} al {{ $fecha_salida }}</h2>
        @if (count($habitaciones) === 0)
            <p>No hay habitaciones disponibles en esas fechas.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Planta</th>
                        <th>Tipo</th>
                        <th>Precio/noche</th>
                        <th colspan="2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($habitaciones as $habitacion)
                        <tr>
                            <td>{{ $habitacion->numero }}</td>
                            <td>{{ $habitacion->planta }}</td>
                            <td>{{ $habitacion->tipo }}</td>
                            <td>{{ $habitacion->precio_noche }} €</td>
                            <td>
                                <a href="/habitaciones/{{ $habitacion->id }}">Ver ficha</a>
                            </td>
                            <td>
                                <a href="/reservas/create?habitacion_id={{ $habitacion->id }}&fecha_entrada={{ $fecha_entrada }}&fecha_salida={{ $fecha_salida }}">
                                    Reservar
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif

    <p>
        <a href="/habitaciones">Gestionar habitaciones</a> |
        <a href="/reservas">Ver todas las reservas</a>
    </p>
</x-layouts.app>
