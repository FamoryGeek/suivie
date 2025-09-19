<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\PouleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedEntryController;
use App\Http\Controllers\DailyRecordController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('poules', PouleController::class);
Route::resource('daily-records', DailyRecordController::class);
Route::resource('feeds', FeedController::class);
Route::resource('feed-entries', FeedEntryController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/details', [ReportController::class, 'details'])->name('reports.details');

Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
Route::get('/reports/export/month', [ReportController::class, 'exportMonth'])->name('reports.export-month');

