<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    Producto::create([
        'nombre'=>'Laptop',
        'precio'=>850,
        'stock'=>10
    ]);

    Producto::create([
        'nombre'=>'Mouse',
        'precio'=>15,
        'stock'=>50
    ]);

    Producto::create([
        'nombre'=>'Teclado',
        'precio'=>25,
        'stock'=>40
    ]);

    Producto::create([
        'nombre'=>'Monitor',
        'precio'=>150,
        'stock'=>20
    ]);
    }
}
