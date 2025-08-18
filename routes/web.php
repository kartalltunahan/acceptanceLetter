<?php

use App\Http\Controllers\acceptanceController;
use App\Http\Controllers\application2Controller;
use App\Http\Controllers\extensionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\applicationController;

Route::get('/', function () {
    return view('home');
});

//test Routeları
Route::get('/test', function () {
    return view('layouts.app');
});

Route::get('/application', [extensionController::class, 'application']);
Route::get('/acceptance', [extensionController::class, 'acceptance']);
Route::get('/about', [extensionController::class, 'about']);
Route::get('/contact', [extensionController::class, 'contact']);
Route::get('/home', [extensionController::class, 'home']);

Route::get('/application', [applicationController::class, 'create'])->name('acceptance.form');
Route::post('/application', [applicationController::class, 'store'])->name('acceptance.kaydet');

Route::get('/acceptance', [applicationController::class, 'index'])->name('application.index');

Route::get('/acceptance', [acceptanceController::class, 'index'])->name('kabul.index');
Route::post('/acceptance/query', [acceptanceController::class, 'sorgula'])->name('kabul.sorgula');

