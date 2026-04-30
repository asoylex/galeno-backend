<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AbastecimientosController;
use App\Http\Controllers\Api\CarritosController;
use App\Http\Controllers\Api\ComprasController;
use App\Http\Controllers\Api\EstadosController;
use App\Http\Controllers\Api\ItemsController;
use App\Http\Controllers\Api\ProductosController;
use App\Http\Controllers\Api\TipoPagosController;


Route::group([

    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {

    Route::post('login',    [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);

});



Route::group(['middleware' => 'api',], function ($router) {

    //Abastecimientos
     Route::resource('abastecimientos', AbastecimientosController::class);
    //Carritos
     //Route::resource('carritos', CarritosController::class);

    Route::get('carritos/{usuario_id}', [CarritosController::class, 'getByUsuario']);
    Route::post('carritos/{user_id}/productos/{producto_id}', [CarritosController::class, 'addProductToCarrito']);
    Route::delete('carritos/{user_id}/productos/{producto_id}', [CarritosController::class, 'removeCarritoItem']);
    //Compras
    Route::post('compras', [ComprasController::class, 'store']);
    Route::get('compras/{usuario_id}', [ComprasController::class, 'getByUsuario']);
    //Estados
     Route::resource('estados', EstadosController::class);
    //Items
     Route::resource('items', ItemsController::class);
    //Productos
     Route::resource('productos', ProductosController::class);
     //Tipo Pago
     Route::resource('tipo-pago', TipoPagosController::class);

});