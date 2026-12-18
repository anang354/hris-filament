<?php

use App\Http\Controllers\ContractController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/contract-setting/preview', [ContractController::class, 'preview'])->name('contract-settings-preview');
    Route::get('/admin/contracts/{id}/print', [ContractController::class, 'print'])->name('contract-print');
});
