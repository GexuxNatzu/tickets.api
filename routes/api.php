<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthAdministradorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ServicesController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SucursalController;
use App\Http\Controllers\Api\TicketsController;
use App\Http\Controllers\Api\ClientController;

Route::get('servicio/{id}', [ServicesController::class, 'show']);
Route::get('servicios', [ServicesController::class, 'index']);
Route::get('servicios/img', [ServicesController::class, 'img']);
Route::get('sucursales', [SucursalController::class, 'index']);



// Rutas Auth clientes
Route::post('login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');


//rutas protegidas por sanctum
Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user', function(Request $request){
        return $request->user();
    });
    //Rutas protegidas del TicketController
    Route::get('/tickets', [TicketsController::class, 'index']);
    Route::get('/ticket/{id}', [TicketsController::class, 'show']);
    Route::post('/create', [TicketsController::class, 'create']);
    Route::put('/ticket/update/{id}', [TicketsController::class, 'update']);
    Route::post('/pay/{id}', [TicketsController::class, 'pay']);


    Route::post('/profile/update', [ClientController::class, 'update']);
});
