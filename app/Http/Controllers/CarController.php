<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\CarPhotos;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        return Cars::with('photos')->get();
    }

    public function store(StoreCarRequest $request)
    {
        $validated = $request->validated();

        $car = Cars::create($validated);

        if (isset($validated['photos'])) {
            CarPhotos::create([
                'car_id' => $car->id,
                'photo1' => $validated['photos'][0] ?? null,
                'photo2' => $validated['photos'][1] ?? null,
                'photo3' => $validated['photos'][2] ?? null,
                'photo4' => $validated['photos'][3] ?? null,
                'photo5' => $validated['photos'][4] ?? null,
                'photo6' => $validated['photos'][5] ?? null,
                'photo7' => $validated['photos'][6] ?? null,
                'photo8' => $validated['photos'][7] ?? null,
            ]);
        }

        return response()->json($car->load('photos'), 201);
    }

    public function show(string $id)
    {
        $car = Cars::with('photos')->find($id);

        if (!$car) {
            return response()->json(['error' => 'Car not found'], 404);
        }

        return $car;
    }

    public function update(UpdateCarRequest $request, string $id)
    {
        $car = Cars::find($id);

        if (!$car) {
            return response()->json(['error' => 'Car not found'], 404);
        }

        $validated = $request->validated();
        $car->update($validated);

        // update photos if needed
        if (isset($validated['photos']) && $car->photos) {
            $car->photos->update([
                'photo1' => $validated['photos'][0] ?? null,
                'photo2' => $validated['photos'][1] ?? null,
                'photo3' => $validated['photos'][2] ?? null,
                'photo4' => $validated['photos'][3] ?? null,
                'photo5' => $validated['photos'][4] ?? null,
                'photo6' => $validated['photos'][5] ?? null,
                'photo7' => $validated['photos'][6] ?? null,
                'photo8' => $validated['photos'][7] ?? null,
            ]);
        }

        return response()->json($car->load('photos'));
    }

    public function destroy(string $id)
    {
        $car = Cars::find($id);

        if (!$car) {
            return response()->json(['error' => 'Car not found'], 404);
        }

        $car->delete();

        return response()->json(['message' => 'Car deleted successfully']);
    }
}