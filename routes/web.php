<?php

use App\Http\Controllers\AtttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('department', DepartmentController::class);
Route::resource('employee', EmployeeController::class);
Route::post('/attendance/in/{employee}', [AtttendanceController::class, 'clockIn'])->name('attendance.clockin');
Route::post('/attendance/out/{employee}', [AtttendanceController::class, 'clockOut'])->name('attendance.clockout');
Route::get('/attendance/logs', [AtttendanceController::class, 'getLogs'])->name('attendance.logs');
