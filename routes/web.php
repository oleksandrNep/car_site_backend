<?php

use Illuminate\Support\Facades\Route;
use App\Models\Cars;

Route::get('/cars', function () {
    return Cars::all();
});
// Route::get('/', function () {
//     return view('welcome');
// });
