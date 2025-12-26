<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('index');
})->name('index');


Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/bank-account', function () {
    return view('bank-account');
})->name('bank-account');

Route::get('/business-setup', function () {
    return view('business-setup');
})->name('business-setup');

Route::get('/externel-approvals', function () {
    return view('externel-approvals');
})->name('externel-approvals');

Route::get('/freezone-license', function () {
    return view('freezone-license');
})->name('freezone-license');

Route::get('/vat-registration', function () {
    return view('vat-registration');
})->name('vat-registration');

Route::get('/visa-process', function () {
    return view('visa-process');
})->name('visa-process');


Route::post('/contact/submit',[HomeController::class,'submit'])->name('contact.submit');

