<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('informatika');
});
route::get('/informatika', function(){
    return('halo informatika 24 kelas A. selamat belajar');
});
Route::redirect('cek', '/informatika');/**/

route::fallback(function(){
    return('halaman tidak ditemukan');
});

