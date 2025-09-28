<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/cars', [CarController::class, 'index']);
Route::get('/cars/{id}', [CarController::class, 'show']);
Route::post('/cars', [CarController::class, 'store']);
Route::put('/cars/{id}', [CarController::class, 'update']);
Route::delete('/cars/{id}', [CarController::class, 'destroy']);
Route::get('/api/exchange-rate', function () {
    $context = stream_context_create([
        "ssl" => ["verify_peer" => false, "verify_peer_name" => false]
    ]);

    $json = file_get_contents("https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange?json", false, $context);
    $data = json_decode($json, true);

    if ($data) {
        foreach ($data as $currency) {
            if ($currency['r030'] == 840) {
                return response()->json(['usd_rate' => $currency['rate']]);
            }
        }
    }
    
    return response()->json(['error' => 'Курс не знайдено'], 500);
});