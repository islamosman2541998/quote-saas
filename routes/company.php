<?php

use App\Http\Controllers\Company\CustomerController;
use App\Http\Controllers\Company\DashboardController;
use App\Http\Controllers\Company\ProductController;
use App\Http\Controllers\Company\QuotationController;
use App\Http\Controllers\Company\RoleController;
use App\Http\Controllers\Company\SettingsController;
use App\Http\Controllers\Company\TemplateController;
use App\Http\Controllers\Company\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'company_user', 'company_active', 'user_active', 'permissions_team'])->name('company.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::patch('users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings/company', [SettingsController::class, 'updateCompany'])->name('settings.company');
    Route::put('settings/quotation', [SettingsController::class, 'updateQuotation'])->name('settings.quotation');
    Route::put('settings/tax', [SettingsController::class, 'updateTax'])->name('settings.tax');
    Route::put('settings/stamp-signature', [SettingsController::class, 'updateStampSignature'])->name('settings.stamp-signature');
    Route::put('settings/localization', [SettingsController::class, 'updateLocalization'])->name('settings.localization');
    Route::put('settings/appearance', [SettingsController::class, 'updateAppearance'])->name('settings.appearance');

    Route::resource('customers', CustomerController::class);
    Route::resource('products', ProductController::class)->except(['show']);

    Route::get('templates', [TemplateController::class, 'index'])->name('templates.index');

    Route::get('quotations', [QuotationController::class, 'index'])->name('quotations.index');
    Route::get('quotations/create', [QuotationController::class, 'create'])->name('quotations.create');
    Route::get('quotations/{quotation}', [QuotationController::class, 'show'])->name('quotations.show');
    Route::get('quotations/{quotation}/edit', [QuotationController::class, 'edit'])->name('quotations.edit');
    Route::post('quotations/{quotation}/duplicate', [QuotationController::class, 'duplicate'])->name('quotations.duplicate');
    Route::get('quotations/{quotation}/download', [QuotationController::class, 'download'])->name('quotations.download');
    Route::delete('quotations/{quotation}', [QuotationController::class, 'destroy'])->name('quotations.destroy');
});
