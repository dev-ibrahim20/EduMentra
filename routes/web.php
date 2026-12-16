<?php

use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/edu/admin/login')->name('home');

Route::prefix('edu')->group(function (): void {
    Route::redirect('/', '/edu/admin/login');

    Route::post('/locale', [LocaleController::class, 'update'])
        ->name('locale.update');

    require __DIR__.'/admin.php';
});
