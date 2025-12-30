<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Home Page - Redirect to posts
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// About Page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Posts CRUD Routes
Route::resource('posts', PostController::class);

// No auth.php required (commented out correctly)
// require __DIR__.'/auth.php';
