<?php

use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\LayerController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::get('/', fn() => redirect()->route('suppliers.index'));

Route::get('/dashboard', fn() => redirect()->route('suppliers.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Suppliers
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

    // Export / Import
    Route::get('/suppliers/{supplier}/export', [ImportExportController::class, 'export'])->name('suppliers.export');
    Route::post('/suppliers/{supplier}/detect-conflicts', [ImportExportController::class, 'detectConflicts'])->name('suppliers.detect-conflicts');
    Route::post('/suppliers/{supplier}/import', [ImportExportController::class, 'import'])->name('suppliers.import');

    // Layups
    Route::post('/suppliers/{supplier}/layups', [LayupController::class, 'store'])->name('suppliers.layups.store');
    Route::get('/suppliers/{supplier}/layups/{layup}', [LayupController::class, 'show'])->name('suppliers.layups.show');
    Route::put('/suppliers/{supplier}/layups/{layup}', [LayupController::class, 'update'])->name('suppliers.layups.update');
    Route::delete('/suppliers/{supplier}/layups/{layup}', [LayupController::class, 'destroy'])->name('suppliers.layups.destroy');

    // Layers
    Route::post('/suppliers/{supplier}/layups/{layup}/layers', [LayerController::class, 'store'])->name('suppliers.layups.layers.store');
    Route::put('/suppliers/{supplier}/layups/{layup}/layers/{layer}', [LayerController::class, 'update'])->name('suppliers.layups.layers.update');
    Route::delete('/suppliers/{supplier}/layups/{layup}/layers/{layer}', [LayerController::class, 'destroy'])->name('suppliers.layups.layers.destroy');
    Route::post('/suppliers/{supplier}/layups/{layup}/layers/reorder', [LayerController::class, 'reorder'])->name('suppliers.layups.layers.reorder');
});

require __DIR__ . '/auth.php';
