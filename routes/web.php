<?php

use App\Http\Controllers\CvController;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Auth routes dari Breeze - sekarang file ini sudah ada
require __DIR__.'/auth.php';

// CV Routes - harus login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [CvController::class, 'index'])->name('dashboard');
    Route::resource('cv', CvController::class);
    Route::get('/cv/{cv}/preview',  [PdfController::class, 'preview'])->name('cv.preview');
    Route::get('/cv/{cv}/download', [PdfController::class, 'download'])->name('cv.download');
});

// CV publik - tanpa login
Route::get('/public/{slug}', function ($slug) {
    $cv = \App\Models\Cv::where('slug', $slug)->where('is_public', true)->firstOrFail();
    return view('cv-templates.' . $cv->template, compact('cv'));
})->name('cv.public');