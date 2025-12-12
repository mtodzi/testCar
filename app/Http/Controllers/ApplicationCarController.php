<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Carbon\Carbon;

class ApplicationCarController extends Controller
{
    public function getAvailableCars(int $user_id, string $start_date, string $end_date){

        $start_date = Carbon::createFromFormat("Y-m-dH:i", $start_date);
        $end_date = Carbon::createFromFormat("Y-m-dH:i", $end_date);
        $employee = User::find($user_id);
        $user_level_comforts = $employee->userComforts;
        $comfort_ids = $user_level_comforts->pluck('comfort_id')->toArray();
        $available_cars = Car::whereIn('comfort_id', $comfort_ids)
            ->whereDoesntHave('application_cars', function ($query) use ($start_date, $end_date) {
                $query->where(function ($q) use ($start_date, $end_date) {
                    $q->where('status', 'open')
                        ->where('start_date', '<', $end_date)
                        ->where('end_date', '>', $start_date);
                });
            })
            ->orderBy('id')
            ->get();
        $cars = [];
        foreach($available_cars as $car){
            $cars[] = [
                'id' => $car->id,
                'name' => $car->name,
                'comfort_name' => $car->comfort->name,
                'comfort_id' => $car->comfort->id
            ];
        }
        return response()->json([
            'status' => 'OK',
            'available_cars' => $cars
        ]);
    }
}
