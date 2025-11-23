<?php

use App\Http\Controllers\PedidosController;
use App\Http\Controllers\UsuariosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Ruta generada automáticamente por Laravel (usada si se maneja autenticación con tokens)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Ruta para el ejercicio 2: Obtener pedidos del usuario con ID 2
Route::get('/ejercicio2', [PedidosController::class, 'ejercicio2']);

// Ruta para el ejercicio 3: Información detallada de pedidos y usuarios
Route::get('/ejercicio3', [PedidosController::class, 'ejercicio3']);

// Ruta para el ejercicio 4: Pedidos cuyo total esté entre 100 y 250
Route::get('/ejercicio4', [PedidosController::class, 'ejercicio4']);

// Ruta para el ejercicio 5: Usuarios cuyo nombre empieza con R
Route::get('/ejercicio5', [UsuariosController::class, 'ejercicio5']);

// Ruta para el ejercicio 6: Número de pedidos del usuario con ID 5
Route::get('/ejercicio6', [PedidosController::class, 'ejercicio6']);

// Ruta para el ejercicio 7: Pedidos ordenados de mayor a menor total
Route::get('/ejercicio7', [PedidosController::class, 'ejercicio7']);

// Ruta para el ejercicio 8: Suma total del campo "total" de la tabla pedidos
Route::get('/ejercicio8', [PedidosController::class, 'ejercicio8']);

// Ruta para el ejercicio 9: Pedido más económico con nombre del usuario
Route::get('/ejercicio9', [PedidosController::class, 'ejercicio9']);

// Ruta para el ejercicio 10: Pedidos agrupados por usuario
Route::get('/ejercicio10', [PedidosController::class, 'ejercicio10']);
