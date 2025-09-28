<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Cars::with('photos')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = $request->validate([
        'brand' => 'required|string|max:255',
        'model' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
        'price' => 'required|numeric|min:0',
        'description' => 'nullable|string',
        'photos' => 'nullable|array'
    ]);

    // Створюємо авто
    $car = Cars::create($validated);

    // Створюємо фото для цього авто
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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Завантажуємо авто разом з фото
        $car = Cars::with('photos')->find($id);

        if (!$car) {
            return response()->json(['error' => 'Car not found'], 404);
        }

        return $car;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $car = Cars::find($id);

        if (!$car) {
            return response()->json(['error' => 'Car not found'], 404);
        }

        $request->validate([
            'brand' => 'sometimes|required|string|max:255',
            'model' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'sometimes|required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $car->update($request->all());

        return response()->json($car);
    }

    /**
     * Remove the specified resource from storage.
     */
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