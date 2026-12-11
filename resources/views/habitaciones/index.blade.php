<x-layouts.app titulo="Listado de habitaciones">
    <table>
        <thead>
            <th>Número: </th>
            <th>Planta: </th>
            <th>Tipo: </th>
            <th>Precio por noche: </th>
            <th colspan="2">Acciones</th>
        </thead>
        <tbody>
            @foreach ($habitaciones as $habitacion)
                <tr>
                    <td>{{ $habitacion->numero }}</td>
                    <td>{{ $habitacion->planta }}</td>
                    <td>{{ $habitacion->tipo }}</td>
                    <td>{{ $habitacion->precio_noche }}</td>
                    <td>
                        <form action="/habitaciones/{{ $habitacion->id }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                    <td>
                        <a href="/habitaciones/{{ $habitacion->id }}/edit">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="/habitaciones/create">Añadir habitación</a>
    <a href="/reservas"> Ver disponibilidad </a>
</x-layouts.app>
