<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //50 Productos farmacia
        Producto::create(['nombre' => 'Paracetamol', 'descripcion' => 'Analgésico y antipirético', 'precio' => 5.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Ibuprofeno', 'descripcion' => 'Analgésico, antiinflamatorio y antipirético', 'precio' => 7.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Amoxicilina', 'descripcion' => 'Antibiótico de amplio espectro', 'precio' => 12.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Loratadina', 'descripcion' => 'Antihistamínico para alergias', 'precio' => 6.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Omeprazol', 'descripcion' => 'Inhibidor de la bomba de protones para el tratamiento de la acidez estomacal', 'precio' => 9.99, 'stock' => 100]);     
        Producto::create(['nombre' => 'Metformina', 'descripcion' => 'Medicamento para la diabetes tipo 2', 'precio' => 14.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Simvastatina', 'descripcion' => 'Medicamento para reducir el colesterol', 'precio' => 11.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Albuterol', 'descripcion' => 'Broncodilatador para el tratamiento del asma', 'precio' => 8.99, 'stock' => 100]);
        Producto::create(['nombre' =>       'Cetirizina', 'descripcion' => 'Antihistamínico para alergias', 'precio' => 6.49, 'stock' => 100]);
        Producto::create(['nombre' => 'Prednisona', 'descripcion' => 'Corticosteroide para reducir la inflamación', 'precio' => 10.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Dipirona', 'descripcion' => 'Analgésico y antipirético', 'precio' => 4.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Claritromicina', 'descripcion' => 'Antibiótico macrólido para infecciones bacterianas', 'precio' => 13.99, 'stock' => 100]);
        Producto::create(['nombre' => 'Dextrometorfano', 'descripcion' => 'Antitusivo para aliviar la tos', 'precio' => 5.49, 'stock' => 100]);
        Producto::create(['nombre' => 'Ranitidina', 'descripcion' => 'Antihistamínico H2 para el tratamiento de la acidez estomacal', 'precio' => 7.49, 'stock' => 100]);
        Producto::create(['nombre' => 'Furosemida', 'descripcion' => 'Diurético para el tratamiento de la hipertensión y la retención de líquidos', 'precio' => 9.49, 'stock' => 100]);
        Producto::create(['nombre' => 'Aspirina', 'descripcion' => 'Analgésico, antiinflamatorio y antipirético', 'precio' => 4.49, 'stock' => 100]);
        Producto::create(['nombre' => 'Clonazepam', 'descripcion' => 'Benzodiacepina para el tratamiento de la ansiedad y los trastornos del sueño', 'precio' => 15.99, 'stock' => 100]);
        }
}
