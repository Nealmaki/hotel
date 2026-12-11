<x-layouts.app titulo="Listado de reservas">
    <table>
        <thead>
            <tr>
                <th>Habitación</th>
                <th>Cliente</th>
                <th>Fecha entrada</th>
                <th>Fecha salida</th>
                <th>Noches</th>
                <th>Precio/noche</th>
                <th>Precio total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservas as $reserva)
                <tr>
                    <td>{{ $reserva->numero_habitacion }}</td>
                    <td>{{ $reserva->nom_cliente }}</td>
                    <td>{{ $reserva->fecha_entrada }}</td>
                    <td>{{ $reserva->fecha_salida }}</td>
                    <td>{{ $reserva->noches }}</td>
                    <td>{{ $reserva->precio_noche }} €</td>
                    <td>{{ $reserva->precio_total }} €</td>
                    <td>
                        <form action="/reservas/{{ $reserva->id }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>
        <a href="/reservas/create">Añadir reserva</a> |
        <a href="/disponibilidad">Consultar disponibilidad</a> |
        <a href="/habitaciones">Listado de habitaciones</a>
    </p>
</x-layouts.app>
