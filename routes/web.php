<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;




Route::get('/', function () {
    return view('home');
});
Route::get('/projets', [ProjectController::class, 'index'])->name('projects.index');
Route::view('/competences', 'competences.index')->name('competences.index');
Route::view('/contact', 'contact.index')->name('contact.index');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
