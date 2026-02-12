<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Laravel jalan 🔥';
});

Route::get('/event-layang', function () {
    return view('event');
});

Route::get('/pendaftaran', function () {
    return view('pendaftaran');
});
Route::get('/detail_event', function () {
    return view('detail_event');
});
Route::get('/dokumentasi', function () {
    return view('dokumentasi');
});
