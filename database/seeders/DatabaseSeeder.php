<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // NUEVOS USUARIOS GENERADOS
        $users = [
            ['nombre' => 'Andrés Molina',    'correo' => 'andresm@example.com',   'telefono' => '7010-1122'],
            ['nombre' => 'Lucía Barrios',    'correo' => 'lbarrios@example.com',  'telefono' => '7254-6633'],
            ['nombre' => 'Valeria Ramos',    'correo' => 'valeria@example.com',   'telefono' => '7890-4521'],
            ['nombre' => 'Miguel Duarte',    'correo' => 'miguel@example.com',    'telefono' => '7444-8899'],
            ['nombre' => 'Sofía Aguilar',    'correo' => 'sofia@example.com',     'telefono' => '7701-3488'],
            ['nombre' => 'Diego Castillo',   'correo' => 'dcastillo@example.com', 'telefono' => '7922-6677'],
            ['nombre' => 'Natalia Prieto',   'correo' => 'nprieto@example.com',   'telefono' => '7633-9012'],
            ['nombre' => 'Esteban Cornejo',  'correo' => 'esteban@example.com',   'telefono' => '7811-4477'],
        ];

        DB::table('usuarios')->insert($users);

        // NUEVOS PEDIDOS GENERADOS
        $orders = [
            // Usuario 1 - Andrés
            ['usuario_id' => 1, 'producto' => 'Tablet 10"',     'cantidad' => 1, 'total' => 220],
            ['usuario_id' => 1, 'producto' => 'Cargador USB-C', 'cantidad' => 1, 'total' => 18],

            // Usuario 2 - Lucía
            ['usuario_id' => 2, 'producto' => 'Teclado Inalámbrico', 'cantidad' => 1, 'total' => 32],

            // Usuario 3 - Valeria
            ['usuario_id' => 3, 'producto' => 'SSD 480GB',      'cantidad' => 1, 'total' => 45],
            ['usuario_id' => 3, 'producto' => 'Cable HDMI',     'cantidad' => 2, 'total' => 20],

            // Usuario 4 - Miguel
            ['usuario_id' => 4, 'producto' => 'Router WiFi 6',  'cantidad' => 1, 'total' => 95],

            // Usuario 5 - Sofía
            ['usuario_id' => 5, 'producto' => 'Impresora Láser', 'cantidad' => 1, 'total' => 160],
            ['usuario_id' => 5, 'producto' => 'Tóner Negro',     'cantidad' => 1, 'total' => 22],

            // Usuario 6 - Diego
            ['usuario_id' => 6, 'producto' => 'Bocinas Bluetooth', 'cantidad' => 1, 'total' => 70],

            // Usuario 7 - Natalia
            ['usuario_id' => 7, 'producto' => 'Memoria RAM 8GB', 'cantidad' => 1, 'total' => 38],
            ['usuario_id' => 7, 'producto' => 'Mouse Gamer',     'cantidad' => 1, 'total' => 25],

            // Usuario 8 - Esteban
            ['usuario_id' => 8, 'producto' => 'Power Bank 20000mAh', 'cantidad' => 1, 'total' => 48],
        ];

        DB::table('pedidos')->insert($orders);
    }
}
