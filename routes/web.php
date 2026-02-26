<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CodeSnippetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Code Snippet Routes
    Route::get('/snippets', [CodeSnippetController::class, 'index'])->name('snippets.index');
    Route::get('/snippets/{codeSnippet}', [CodeSnippetController::class, 'show'])->name('snippets.show');
    Route::post('/snippets', [CodeSnippetController::class, 'store'])->name('snippets.store');
    Route::delete('/snippets/{codeSnippet}', [CodeSnippetController::class, 'destroy'])->name('snippets.destroy');
});

require __DIR__.'/auth.php';

