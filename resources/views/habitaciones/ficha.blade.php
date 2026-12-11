<x-layouts.app titulo="Ficha de habitación {{ $habitacion->numero }}">
    <ul>
        <li><strong>Número:</strong> {{ $habitacion->numero }}</li>
        <li><strong>Planta:</strong> {{ $habitacion->planta }}</li>
        <li><strong>Tipo:</strong> {{ $habitacion->tipo }}</li>
        <li><strong>Precio por noche:</strong> {{ $habitacion->precio_noche }} €</li>
    </ul>

    <h2>Próximas reservas</h2>
    @if (count($reservas) === 0)
        <p>Esta habitación no tiene próximas reservas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Noches</th>
                    <th>Precio/noche</th>
                    <th>Precio total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reservas as $reserva)
                    <tr>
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
                                <button type="submit">Cancelar reserva</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p>
        <a href="/reservas/create?habitacion_id={{ $habitacion->id }}">Nueva reserva para esta habitación</a> |
        <a href="/disponibilidad">Volver a disponibilidad</a> |
        <a href="/habitaciones">Volver al listado</a>
    </p>
</x-layouts.app>
