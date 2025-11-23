<?php

namespace App\Http\Controllers;

use App\Models\Pedidos;
use Illuminate\Http\Request;
use function Laravel\Prompts\select;
use function Laravel\Prompts\table;

class PedidosController extends Controller
{

 /**
     * Recupera todos los pedidos asociados al usuario con ID 2.    
     */
    public function ejercicio2(){
        try {

            // Busca todos los pedidos donde el usuario_id sea 2
            $orders = \DB::table('pedidos')->where('usuario_id', 2)->get();

            // Retorna la cantidad encontrada y los pedidos
            return response()->json([
                'found_count' => $orders->count(),
                'orders' => $orders,
                'status' => 200
            ], 200);

        } catch (\Exception $e) {

            // Respuesta cuando ocurre un error en la consulta
            return response()->json([
                'message' => 'Error retrieving orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Obtén la información detallada de los pedidos, incluyendo el nombre y correo electrónico de los usuarios
     */
    public function ejercicio3(){
        try {

            // Se hace un JOIN para unir pedidos con usuarios y obtener información combinada
            $orders = \DB::table('pedidos')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->select('usuarios.nombre', 'usuarios.correo', 'pedidos.producto', 'pedidos.cantidad', 'pedidos.total')
            ->get();

            // Se devuelve la información encontrada
            return response()->json([
                'found_count' => $orders->count(),
                'data' => $orders,
                'status' => 200
            ], 200);

        } catch (\Exception $e) {

            // Error al procesar la consulta
            return response()->json([
                'message' => 'Error fetching data',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /**
     * Recupera todos los pedidos cuyo total esté en el rango de $100 a $250.
     */
    public function ejercicio4(){
        try {

            // Filtro para traer pedidos cuyo total esté entre 100 y 250
            $orders = \DB::table('pedidos')
            ->whereBetween('total', [100, 250])
            ->get();

            // Retorna los pedidos encontrados
            return response()->json([
                'found_count' => $orders->count(),
                'orders' => $orders,
                'status' => 200
            ],200);

        } catch (\Exception $e) {

            // Error en la operación
            return response()->json([
                'message' => 'Error fetching data',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }


    /**
     * Calcula el total de registros en la tabla de pedidos para el usuario con ID 5.
     */
    public function ejercicio6()   {
        try {

            // Se cuenta cuántos pedidos tiene el usuario con ID 5
            $ordersCount = \DB::table('pedidos')
            ->selectRaw('count(*) as numero_de_pedidos_usuario_ID5')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->where('usuarios.id', '=' , '5')
            ->get();

            // Respuesta con el número total
            return response()->json([
                'result' => $ordersCount,
                'status' => 200
            ]);

        } catch (\Exception $e) {

            // Error durante la consulta
            return response()->json([
                'message' => 'Error fetching data',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /**
     * Recupera todos los pedidos junto con la información de los usuarios,
     * ordenándolos de forma descendente según el total del pedido.
     */
    public function ejercicio7()  {
        try {

            // Se combinan usuarios y pedidos, luego se ordenan de mayor a menor por total
            $ordersOrganized = \DB::table('pedidos')
            ->select('usuarios.nombre', 'usuarios.correo', 'pedidos.producto', 'pedidos.cantidad', 'pedidos.total')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->orderBy('total', 'desc')
            ->get();

            // Respuesta con la lista ordenada
            return response()->json([
                'found_count' => $ordersOrganized->count(),
                'data' => $ordersOrganized,
                'status' => 200
            ], 200);
            
        } catch (\Exception $e) {

            // Error en la consulta
            return response()->json([
                'message' => 'Error retrieving orders',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /** 
     * Obtén la suma total del campo "total" en la tabla de pedidos.
     */
    public function ejercicio8(){
        try {

            // Calcula la suma total de todos los pedidos
            $totalOrders = \DB::table('pedidos')
            ->selectRaw('SUM(total) as suma_de_el_total_de_la_tabla_pedidos')
            ->get();

            // Retorna la suma calculada
            return response()->json([
                'total_sum' => $totalOrders,
                'status' => 200
            ], 200);

        } catch (\Exception $e) {

            // Error al sumar los datos
            return response()->json([
                'message' => 'Error retrieving data',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /**
     * Encuentra el pedido más económico, junto con el nombre del usuario asociado
     */
    public function ejercicio9(){
        try {

            // Ordena los pedidos de menor a mayor y toma el primero (el más barato)
            $orderEconomico = \DB::table('pedidos')
            ->select('pedidos.*', 'usuarios.nombre as nombre_de_usuario')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->orderBy('pedidos.total', 'asc')
            ->first();

            // Respuesta con el pedido más económico
            return response()->json([
                'data' => $orderEconomico,
                'status' => 200
            ], 200);

        } catch (\Exception $e) {

            // Error al obtener el dato
           return response()->json([
                'message' => 'Error retrieving data',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    /**
     * Obtén el producto, la cantidad y el total de cada pedido, agrupándolos por usuario
     */
    public function ejercicio10 (){
        try {

            // Se obtienen pedidos junto a usuarios, se ordenan y luego se agrupan por ID del usuario
            $ordersOrganized = \DB::table('pedidos')
            ->select('usuarios.*', 'pedidos.producto', 'pedidos.cantidad', 'pedidos.total')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->orderBy('usuarios.id', 'asc')
            ->get()
            ->groupBy('usuario_id'); // Agrupa pedidos de cada usuario

            // Devuelve los pedidos agrupados
            return response()->json([
                'data' => $ordersOrganized,
                'status' => 200
            ], 200);

        } catch (\Exception $e) {

            // Manejo de error
            return response()->json([
                'message' => 'Error retrieving orders',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }


}
