<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('home', [
        'title' => 'Home',
    ]);
});

Route::get('/team', function () {
    return view('team', [
        'title' => 'Team',
    ]);
});

Route::get('/projects', function () {
    return view('projects', [
        'title' => 'Projects',
    ]);
});

Route::get('/calendar', function () {
    return view('calendar', [
        'title' => 'Calendar',
    ]);
});

Route::get('/reports', function () {
    return view('reports', [
        'title' => 'Reports',
    ]);
});

