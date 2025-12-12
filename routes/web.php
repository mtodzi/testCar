<?php

use App\Livewire\Cars\CreateCar;
use App\Livewire\Cars\IndexCar;
use App\Livewire\Cars\UpdateCar;
use App\Livewire\Comforts\CreateComfort;
use App\Livewire\Comforts\IndexComfort;
use App\Livewire\Comforts\UpdateComfort;
use App\Livewire\Employees\AddComfortEmployee;
use App\Livewire\Employees\ApplicationCarEmployee;
use App\Livewire\Employees\CreateEmployee;
use App\Livewire\Employees\IndexEmployee;
use App\Livewire\Employees\UpdateEmployee;
use App\Livewire\Position\CreatePosition;
use App\Livewire\Position\IndexPosition;
use App\Livewire\Position\UpdatePosition;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/position/create', CreatePosition::class)->name('position.create');
    Route::get('/position/index', IndexPosition::class)->name('position.index');
    Route::get('/position/update/{id}', UpdatePosition::class)->name('position.update');

    Route::get('/employees/index', IndexEmployee::class)->name('employees.index');
    Route::get('/employees/update/{id}', UpdateEmployee::class)->name('employees.update');
    Route::get('/employees/create', CreateEmployee::class)->name('employees.create');
    Route::get('/employees/add_comfort/{id}', AddComfortEmployee::class)->name('employees.add_comfort');
    Route::get('/employees/application_car/{id}', ApplicationCarEmployee::class)->name('employees.application_car');

    Route::get('/comforts/index', IndexComfort::class)->name('comforts.index');
    Route::get('/comforts/create', CreateComfort::class)->name('comforts.create');
    Route::get('/comforts/update/{id}', UpdateComfort::class)->name('comforts.update');

    Route::get('/cars/index', IndexCar::class)->name('cars.index');
    Route::get('/cars/create', CreateCar::class)->name('cars.create');
    Route::get('/cars/update/{id}', UpdateCar::class)->name('cars.update');

    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
