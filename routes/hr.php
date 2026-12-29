<?php

use App\Http\Controllers\Api\Hr\EmployeeController;
use App\Http\Controllers\Api\Hr\HrUnitController;
use Illuminate\Support\Facades\Route;


Route::get('hr/employees', [EmployeeController::class, 'index']);

Route::post('hr/employees', [EmployeeController::class, 'store'])->middleware('throttle:30,1');

Route::get('hr/employees/{employee}', [EmployeeController::class, 'show'])->whereNumber('employee');

Route::put('hr/employees/{employee}', [EmployeeController::class, 'update'])->whereNumber('employee')->middleware('throttle:30,1');


foreach (['team' => 'teams', 'territory' => 'territories'] as $kind => $path) {
    Route::get("hr/{$path}", [HrUnitController::class, 'index'])->defaults('kind', $kind);

    Route::post("hr/{$path}", [HrUnitController::class, 'store'])->defaults('kind', $kind)->middleware('throttle:30,1');

    Route::get("hr/{$path}/{unit}", [HrUnitController::class, 'show'])->defaults('kind', $kind)->whereNumber('unit');

    Route::put("hr/{$path}/{unit}", [HrUnitController::class, 'update'])->defaults('kind', $kind)->whereNumber('unit')->middleware('throttle:30,1');
}
