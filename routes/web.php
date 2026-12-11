<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/habitaciones', function () {
    $habitaciones = DB::select('SELECT * FROM habitaciones ORDER BY numero');
    return view('habitaciones.index', [
        'habitaciones' => $habitaciones,
    ]);
});

Route::get('/habitaciones/create', function () {
    return view('habitaciones.create');
});

Route::post('/habitaciones', function () {
    $numero = request('numero');
    $planta = request('planta');
    $tipo = request('tipo');
    $precio_noche = request('precio_noche');

    $errores = [];

    if (empty($numero)) {
        $errores['numero'] = 'El número es obligatorio.';
    } elseif (!ctype_digit($numero)) {
        $errores['numero'] = 'Debe ser un número.';
    } else {
        $habitaciones = DB::select('SELECT * FROM habitaciones WHERE numero = ?', [$numero]);
        if (count($habitaciones) > 0) {
            $errores['numero'] = 'El número ya existe.';
        }
    }

    if (empty($tipo)) {
        $errores['tipo'] = 'El tipo es obligatorio.';
    }

    if (empty($planta)) {
        $errores['planta'] = 'La planta es obligatoria.';
    }

    if (empty($precio_noche)) {
        $errores['precio_noche'] = 'El precio es obligatorio.';
    }elseif (!is_numeric($precio_noche)) {
        $errores['precio_noche'] = 'Debe ser un número válido.';
    }

    if (!empty($errores)) {
        return redirect()->back()
            ->withErrors($errores)
            ->withInput();
    }

    DB::insert('INSERT INTO habitaciones (numero, planta, tipo, precio_noche)
                VALUES (?, ?, ?, ?)', [
        $numero,
        $planta,
        $tipo,
        $precio_noche
    ]);

    return redirect('/habitaciones');
});

Route::delete('/habitaciones/{id}', function ($id) {
    DB::delete('DELETE FROM habitaciones WHERE id = ?', [$id]);
    return redirect('/habitaciones');
});

// --- EDITAR HABITACIÓN ---
Route::get('/habitaciones/{id}/edit', function ($id) {
    $habitaciones = DB::select('SELECT * FROM habitaciones WHERE id = ?', [$id]);

    if (count($habitaciones) === 0) {
        abort(404);
    }

    return view('habitaciones.edit', [
        'habitacion' => $habitaciones[0],
    ]);
});

Route::put('/habitaciones/{id}', function ($id) {
    $numero = request('numero');
    $planta = request('planta');
    $tipo = request('tipo');
    $precio_noche = request('precio_noche');

    $errores = [];

    if (empty($numero)) {
        $errores['numero'] = 'El número es obligatorio.';
    } elseif (!ctype_digit($numero)) {
        $errores['numero'] = 'Debe ser un número.';
    } else {
        $habitaciones = DB::select('SELECT * FROM habitaciones WHERE numero = ? AND id != ?', [$numero, $id]);
        if (count($habitaciones) > 0) {
            $errores['numero'] = 'El número ya existe.';
        }
    }

    if (empty($tipo)) {
        $errores['tipo'] = 'El tipo es obligatorio.';
    }

    if ($planta === null || $planta === '') {
        $errores['planta'] = 'La planta es obligatoria.';
    }

    if (empty($precio_noche)) {
        $errores['precio_noche'] = 'El precio es obligatorio.';
    } elseif (!is_numeric($precio_noche)) {
        $errores['precio_noche'] = 'Debe ser un número válido.';
    }

    if (!empty($errores)) {
        return redirect()->back()->withErrors($errores)->withInput();
    }

    DB::update('UPDATE habitaciones SET numero = ?, planta = ?, tipo = ?, precio_noche = ? WHERE id = ?', [
        $numero,
        $planta,
        $tipo,
        $precio_noche,
        $id,
    ]);

    return redirect('/habitaciones');
});

// --- PANTALLA PRINCIPAL: CONSULTA DE DISPONIBILIDAD ---
Route::get('/disponibilidad', function () {
    $fecha_entrada = request('fecha_entrada');
    $fecha_salida = request('fecha_salida');
    $habitaciones = [];
    $errores = [];

    // Solo buscamos si el usuario ha enviado ambas fechas en el formulario GET
    if ($fecha_entrada || $fecha_salida) {
        if (empty($fecha_entrada)) {
            $errores['fecha_entrada'] = 'La fecha de entrada es obligatoria.';
        }
        if (empty($fecha_salida)) {
            $errores['fecha_salida'] = 'La fecha de salida es obligatoria.';
        } elseif ($fecha_entrada && $fecha_salida <= $fecha_entrada) {
            $errores['fecha_salida'] = 'La fecha de salida debe ser posterior a la de entrada.';
        }

        if (empty($errores)) {
            $habitaciones = DB::select('
                SELECT *
                FROM habitaciones h
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM reservas r
                    WHERE r.habitacion_id = h.id
                      AND r.fecha_entrada < ?
                      AND r.fecha_salida > ?
                )
                ORDER BY h.numero
            ', [$fecha_salida, $fecha_entrada]);
        }
    }

   return view('reservas.disponibilidad', [
    'habitaciones' => $habitaciones,
    'fecha_entrada' => $fecha_entrada,
    'fecha_salida' => $fecha_salida,
    'errores' => $errores,
]);
});

// --- FICHA DETALLADA DE HABITACIÓN (SHOW) Y SUS PRÓXIMAS RESERVAS ---
Route::get('/habitaciones/{id}', function ($id) {
    $habitaciones = DB::select('SELECT * FROM habitaciones WHERE id = ?', [$id]);

    if (count($habitaciones) === 0) {
        abort(404);
    }

    // Próximas reservas ordenadas por fecha_entrada + precio total calculado
    $reservas = DB::select('
        SELECT *,
               (fecha_salida - fecha_entrada) AS noches,
               ((fecha_salida - fecha_entrada) * precio_noche) AS precio_total
        FROM reservas
        WHERE habitacion_id = ?
          AND fecha_salida >= CURRENT_DATE
        ORDER BY fecha_entrada
    ', [$id]);

    return view('habitaciones.ficha', [
        'habitacion' => $habitaciones[0],
        'reservas' => $reservas,
    ]);
});

Route::get('/reservas', function () {
    $reservas = DB::select('
        SELECT r.*,
               h.numero AS numero_habitacion,
               (r.fecha_salida - r.fecha_entrada) AS noches,
               ((r.fecha_salida - r.fecha_entrada) * r.precio_noche) AS precio_total
        FROM reservas r
        JOIN habitaciones h ON r.habitacion_id = h.id
        ORDER BY r.fecha_entrada
    ');

    return view('reservas.index', [
        'reservas' => $reservas,
    ]);
});

// --- CREAR Y ELIMINAR RESERVAS (SIN EDIT) ---
Route::get('/reservas/create', function () {
    $habitaciones = DB::select('SELECT * FROM habitaciones ORDER BY numero');

    return view('reservas.create', [
        'habitaciones' => $habitaciones,
        'habitacion_id_preseleccionada' => request('habitacion_id'),
        'fecha_entrada_preseleccionada' => request('fecha_entrada'),
        'fecha_salida_preseleccionada' => request('fecha_salida'),
    ]);
});

Route::post('/reservas', function () {
    $habitacion_id = request('habitacion_id');
    $nom_cliente = request('nom_cliente');
    $fecha_entrada = request('fecha_entrada');
    $fecha_salida = request('fecha_salida');

    $errores = [];

    if (empty($habitacion_id)) {
        $errores['habitacion_id'] = 'Debe seleccionar una habitación.';
    } else {
        $habitaciones = DB::select('SELECT * FROM habitaciones WHERE id = ?', [$habitacion_id]);
        if (count($habitaciones) === 0) {
            $errores['habitacion_id'] = 'La habitación seleccionada no existe.';
        }
    }

    if (empty($nom_cliente)) {
        $errores['nom_cliente'] = 'El nombre del cliente es obligatorio.';
    }

    if (empty($fecha_entrada)) {
        $errores['fecha_entrada'] = 'La fecha de entrada es obligatoria.';
    }

    if (empty($fecha_salida)) {
        $errores['fecha_salida'] = 'La fecha de salida es obligatoria.';
    } elseif ($fecha_entrada && $fecha_salida <= $fecha_entrada) {
        $errores['fecha_salida'] = 'La fecha de salida debe ser posterior a la de entrada.';
    }

    // Comprobar que no haya reservas solapadas en esa habitación
    if (empty($errores)) {
        $solapadas = DB::select('
            SELECT 1 FROM reservas
            WHERE habitacion_id = ?
              AND fecha_entrada < ?
              AND fecha_salida > ?
        ', [$habitacion_id, $fecha_salida, $fecha_entrada]);

        if (count($solapadas) > 0) {
            $errores['fecha_entrada'] = 'La habitación ya está reservada en esas fechas.';
        }
    }

    if (!empty($errores)) {
        return redirect()->back()->withErrors($errores)->withInput();
    }

    // Cogemos el precio_noche actual de la habitación para guardarlo en la reserva
    $precio_noche = $habitaciones[0]->precio_noche;

    DB::insert('INSERT INTO reservas (habitacion_id, nom_cliente, precio_noche, fecha_entrada, fecha_salida)
                VALUES (?, ?, ?, ?, ?)', [
        $habitacion_id,
        $nom_cliente,
        $precio_noche,
        $fecha_entrada,
        $fecha_salida,
    ]);

    return redirect('/habitaciones/' . $habitacion_id);
});

Route::delete('/reservas/{id}', function ($id) {
    $reservas = DB::select('SELECT * FROM reservas WHERE id = ?', [$id]);
    DB::delete('DELETE FROM reservas WHERE id = ?', [$id]);

    if (count($reservas) > 0) {
        return redirect('/habitaciones/' . $reservas[0]->habitacion_id);
    }

    return redirect('/disponibilidad');
});


