
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('welcome');
});

// Testing
Route::get('/halo', function () {
    return 'Halo, Laravel';
});

// Route CRUD Data Barang
Route::resource('barang', BarangController::class);
