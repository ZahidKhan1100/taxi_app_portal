<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    if (app()->environment('production')) {
        return view('coming-soon');
    }

    return redirect('/admin'); // or your dev dashboard
});
