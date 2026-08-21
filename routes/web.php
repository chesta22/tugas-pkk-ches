<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function() {
return view('about', ['title' => 'About']);
});

Route::get('/home', function() {
return view('home', ['title' => 'Home']);
});

Route::get('/contact', function() {
return view('contact', ['title' => 'Contact']);
});

Route::get('/contract', function() {
return view('contract', ['title' => 'Contract']);
});

Route::get('/blog', function() {
return view('blog', ['title' => 'Blog']);
});

Route::get('/blog2', function() {
return view('blog2');
});

Route::get('/home2', function() {
return view('home2');
});

Route::get('/contact2', function() {
return view('contact2');
});

Route::get('/about2', function() {
return view('about2');
});