<?php

use App\Http\Controllers\ApplicationCarController;
use App\Livewire\Employees\ApplicationCarEmployee;
use Illuminate\Support\Facades\Route;


Route::middleware(['api'])->group(function () {
    //start_date and end_date must be in format Y-m-d\TH:i
    Route::get('/employees/get_application_car/{user_id}/{start_date}/{end_date}', [ApplicationCarController::class, 'getAvailableCars'])->name('employees.get_application_car');

});
