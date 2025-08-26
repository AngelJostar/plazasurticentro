<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Route::get('/aviso-de-privacidad', function () {
//     return view('aviso-de-privacidad');
// });


Route::view('/renta-tu-local', '/pages/renta-tu-local')->name('renta-tu-local');

Route::view('/belleza', '/pages/belleza')->name('belleza');

Route::view('/bisuteria', '/pages/bisuteria')->name('bisuteria');

Route::view('/fiestas', '/pages/fiestas')->name('fiestas');

Route::view('/moda', '/pages/moda')->name('moda');

Route::view('/tecnologia', '/pages/tecnologia')->name('tecnologia');

Route::view('/hogar', '/pages/hogar')->name('hogar');

Route::view('/papeleria', '/pages/papeleria')->name('papeleria');

Route::view('/juguetes', '/pages/juguetes')->name('juguetes');

Route::view('/temporada', '/pages/temporada')->name('temporada');

// Route::view('/ubicacion', '/pages/ubicacion')->name('ubicacion');

Route::view('/ubicacion', '/pages/contacto')->name('contacto');

