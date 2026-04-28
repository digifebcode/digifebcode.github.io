<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('informatika');
});
route::get('/informatika', function(){
    return('halo informatika 24 kelas A. selamat belajar');
});

Route::get('/divisi', function () {
    return view('divisi');
});

Route::redirect('cek', '/informatika');/**/

route::fallback(function(){
    return view('not_found');
});

