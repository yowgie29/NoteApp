<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Note Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::resource('notes', NoteController::class);
    Route::get('/notes/search', [NoteController::class, 'search'])->name('notes.search');
    Route::patch('/notes/{id}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::patch('/notes/{id}/archive', [NoteController::class, 'archive'])->name('notes.archive');
    Route::patch('/notes/{id}/unarchive', [NoteController::class, 'unarchive'])->name('notes.unarchive');
});