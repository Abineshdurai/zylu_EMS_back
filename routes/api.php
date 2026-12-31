<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/getAllEmployees', [EmployeeController::class, 'index']);
Route::post('/createEmployee', [EmployeeController::class, 'create']);
Route::get('/getEmployeeById/{employeeId}', [EmployeeController::class, 'getEmployyeById']);
Route::put('/updateEmployee', [EmployeeController::class, 'update']);
Route::delete('/deleteEmployee', [EmployeeController::class, 'destroy']);
Route::post('/restoreEmployee', [EmployeeController::class, 'restore']);