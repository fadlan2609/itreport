<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReportController::class, 'index'])->name('home');

Route::prefix('api')->group(function () {
    Route::get('/reports', [ReportController::class, 'getReports']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::put('/reports/{id}', [ReportController::class, 'update']);
    Route::delete('/reports/{id}', [ReportController::class, 'destroy']);
});

Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
Route::get('/export/word', [ReportController::class, 'exportWord'])->name('export.word');