<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('employees.index');
});

// This single line creates all 7 RESTful routes:
// GET    /employees             employees.index
// GET    /employees/create      employees.create
// POST   /employees             employees.store
// GET    /employees/{employee}  employees.show
// GET    /employees/{employee}/edit employees.edit
// PUT    /employees/{employee}  employees.update
// DELETE /employees/{employee}  employees.destroy
Route::resource('employees', EmployeeController::class);
