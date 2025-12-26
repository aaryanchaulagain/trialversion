<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    phpinfo();
});

Route::get('/login', function(){
    return view('frontend.pages.login');
});
Route::get('/signup', function(){
    return view('frontend.pages.signup');
});
