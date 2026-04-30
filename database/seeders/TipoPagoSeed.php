<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoPago;

class TipoPagoSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipoPago::create(['nombre' => 'Efectivo', 'descripcion' => 'Pago en efectivo']);
        TipoPago::create(['nombre' => 'Tarjeta de crédito', 'descripcion' => 'Pago con tarjeta de crédito']);
        TipoPago::create(['nombre' => 'Transferencia bancaria', 'descripcion' => 'Pago mediante transferencia bancaria']);
    }
}
