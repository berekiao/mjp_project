<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/apropos', function () {
    return view('apropos');
})->name('apropos');

Route::get('/activite', function () {
    return view('activite');
})->name('activite');

Route::get('/temoignages', function () {
    return view('temoignages');
})->name('temoignages');

Route::get('/evenements', function () {
    return view('evenements');
})->name('evenements');

Route::get('/ressources', function () {
    return view('ressources');
})->name('ressources');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/espace-membre', function () {
    return view('espace-membre');
})->name('espace-membre');
