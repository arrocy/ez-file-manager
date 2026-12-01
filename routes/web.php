<?php

use Arrocy\FileManager\Http\Controllers\FileManagerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified'])->prefix('file-manager')->name('file-manager.')->group(function (): void {
    Route::get('/', [FileManagerController::class, 'index'])->name('index');
    Route::post('/upload', [FileManagerController::class, 'upload'])->name('upload');
    Route::post('/folder', [FileManagerController::class, 'createFolder'])->name('folder');
    Route::get('/download', [FileManagerController::class, 'download'])->name('download');
    Route::delete('/item', [FileManagerController::class, 'delete'])->name('delete');
});
