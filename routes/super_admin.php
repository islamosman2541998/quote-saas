<?php

use App\Http\Controllers\SuperAdmin\CompanyController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\TemplateController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::put('companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::patch('companies/{company}/activate', [CompanyController::class, 'activate'])->name('companies.activate');
    Route::patch('companies/{company}/suspend', [CompanyController::class, 'suspend'])->name('companies.suspend');

    Route::get('templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::put('templates/{template}', [TemplateController::class, 'update'])->name('templates.update');
    Route::patch('templates/{template}/activate', [TemplateController::class, 'activate'])->name('templates.activate');
    Route::patch('templates/{template}/deactivate', [TemplateController::class, 'deactivate'])->name('templates.deactivate');
    Route::patch('templates/{template}/move-up', [TemplateController::class, 'moveUp'])->name('templates.move-up');
    Route::patch('templates/{template}/move-down', [TemplateController::class, 'moveDown'])->name('templates.move-down');
});
