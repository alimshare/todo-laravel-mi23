<?php

use App\Http\Controllers\API\TodoApiController;
use Illuminate\Support\Facades\Route;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/todo',         [TodoApiController::class, 'list'])->name('todo');
Route::post('/todo',        [TodoApiController::class, 'add'])->name('todo.add');
Route::put('/todo/{id}',    [TodoApiController::class, 'update'])->name('todo.edit');
Route::delete('/todo/{id}', [TodoApiController::class, 'delete'])->name('todo.delete');