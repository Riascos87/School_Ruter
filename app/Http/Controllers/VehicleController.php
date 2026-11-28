<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function edit(Request $request): View
    {
        $vehicle = Vehicle::firstOrNew(['driver_id' => $request->user()->id]);
        return view('vehicle.edit', compact('vehicle'));
    }

    public function update(Request $request): RedirectResponse
    {
        $vehicle = Vehicle::firstOrNew(['driver_id' => $request->user()->id]);
        $data = $request->validate([
            'plate' => ['required', 'string', 'max:12', Rule::unique('vehicles', 'plate')->ignore($vehicle->id)],
            'model' => ['required', 'string', 'max:40'],
            'color' => ['required', 'string', 'max:40'],
            'engine_number' => ['required', 'string', 'max:60', Rule::unique('vehicles', 'engine_number')->ignore($vehicle->id)],
            'chassis_number' => ['required', 'string', 'max:60', Rule::unique('vehicles', 'chassis_number')->ignore($vehicle->id)],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        $vehicle->fill($data);
        $vehicle->driver_id = $request->user()->id;
        $vehicle->save();

        return back()->with('success', 'Información del vehículo guardada.');
    }
}
