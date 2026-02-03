<?php

use Illuminate\Support\Facades\Route;
use Espgcode\LandingSuite\Http\Controllers\Admin\SliderController;
use Espgcode\LandingSuite\Http\Controllers\Admin\SlideController;

Route::group([
    'prefix' => config('landing-suite.route_prefix', 'admin/landing'),
    'middleware' => config('landing-suite.middleware', ['web', 'auth']),
    'as' => 'landing-suite.',
], function () {
    // Sliders
    Route::get('/sliders', [SliderController::class, 'index'])->name('sliders.index');
    Route::post('/sliders', [SliderController::class, 'store'])->name('sliders.store');
    Route::get('/sliders/{slider}/edit', [SliderController::class, 'edit'])->name('sliders.edit');
    Route::put('/sliders/{slider}', [SliderController::class, 'update'])->name('sliders.update');
    Route::delete('/sliders/{slider}', [SliderController::class, 'destroy'])->name('sliders.destroy');

    // Slides builder
    Route::get('/sliders/{slider}/builder', [SlideController::class, 'builder'])->name('sliders.builder');
    Route::post('/sliders/{slider}/slides', [SlideController::class, 'store'])->name('slides.store');
    Route::put('/slides/{slide}', [SlideController::class, 'update'])->name('slides.update');
    Route::delete('/slides/{slide}', [SlideController::class, 'destroy'])->name('slides.destroy');
});
