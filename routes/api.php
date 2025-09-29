<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\SensorController;
use App\Http\Controllers\CamaraController;
use App\Http\Controllers\ActuadorController;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\Api\AlertaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ResumenController;
use App\Http\Controllers\Api\LecturaController;
use App\Http\Controllers\Api\CalendarioRiegoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProgramacionRiegoController;

use App\Http\Controllers\RegistroRiegoController;

use App\Http\Controllers\CultivoController;

//use App\Http\Controllers\Api\SensorControlador_CRUD;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
//ruta para usuarios login

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
     // rutas para el login con sanctum
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
//Ruta camara guarda imagenes cada 60s esp32cam
Route::post('/captura', [CamaraController::class, 'store']);

// Rutas para CRUD de usuarios
Route::get('/usuarios', [UserController::class, 'index']);  // Obtener todos los usuarios
Route::post('/usuarios', [UserController::class, 'store']);  // Crear un nuevo usuario
Route::get('/usuarios/{id}', [UserController::class, 'show']);  // Obtener un usuario por ID
Route::put('/usuarios/{id}', [UserController::class, 'update']);  // Actualizar un usuario
Route::delete('/usuarios/{id}', [UserController::class, 'destroy']);  // Eliminar un usuario

//ruta calendario de riegos
Route::get('/calendario-riego', [CalendarioRiegoController::class, 'index']);
Route::post('/calendario-riego', [CalendarioRiegoController::class, 'store']);
Route::delete('/calendario-riego/{id}', [CalendarioRiegoController::class, 'destroy']);
//Route::apiResource('sensores', SensorControlador_CRUD::class);

// 📌 RUTAS DE ALERTAS
Route::get('/alertas', [AlertaController::class, 'index']); // Todas las alertas
Route::get('/alertas/activas', [AlertaController::class, 'alertasActivas']); // Solo alertas activas
Route::put('/alertas/{id}/resolver', [AlertaController::class, 'resolverAlerta']); // Resolver alerta

// 📌 CRUD para sensores
Route::get('/sensores', [SensorController::class, 'index']); // Obtener todos los sensores con sus lecturas
Route::get('/sensores/{tipo}', [SensorController::class, 'show']); // Obtener sensores por tipo
Route::post('/sensores', [SensorController::class, 'store']); // Crear un sensor
Route::put('/sensores/{id}', [SensorController::class, 'update']); // Actualizar un sensor
Route::delete('/sensores/{id}', [SensorController::class, 'destroy']); // Eliminar un sensor

// 📌 Rutas programacion de riego, registro
Route::get('/programaciones-riego', [ProgramacionRiegoController::class, 'index']);
Route::post('/programaciones-riego', [ProgramacionRiegoController::class, 'store']);
Route::put('/programaciones-riego/{id}', [ProgramacionRiegoController::class, 'update']);
Route::delete('/programaciones-riego/{id}', [ProgramacionRiegoController::class, 'destroy']);

Route::get('/registros-riego', [RegistroRiegoController::class, 'index']);
Route::post('/registros-riego', [RegistroRiegoController::class, 'store']);
Route::put('/registros-riego/{id}', [RegistroRiegoController::class, 'update']);
Route::delete('/registros-riego/{id}', [RegistroRiegoController::class, 'destroy']);

Route::get('/cultivos', [CultivoController::class, 'index']);
// 📌 CRUD para lecturas
Route::post('/lecturas', [SensorController::class, 'storeLectura']); // Registrar una nueva lectura
Route::get('/lecturas', [SensorController::class, 'getLecturas']); // Obtener todas las lecturas
// 📌 pruebas defron end
Route::get('/resumen-prueba', [ResumenController::class, 'index']);
// 📌 api para graficos 50 primeros
Route::get('/lecturas', [LecturaController::class, 'index']);
// 📌 CRUD para actuadores
Route::post('/actuador/control', [ActuadorController::class, 'activarActuador']);

Route::apiResource('sensores', SensorController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {

    return $request->user();

});
