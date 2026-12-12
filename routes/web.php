<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyCatalogController;
use App\Http\Controllers\PropertyInquiryController;
use App\Http\Controllers\PropertyInquiryIndexController;
use App\Http\Controllers\PropertyManagementController;
use App\Http\Controllers\PropertyShowController;
use Illuminate\Support\Facades\Route;

Route::get('/', PropertyCatalogController::class)->name('properties.index');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/imoveis/novo', [PropertyManagementController::class, 'create'])->name('properties.create');
    Route::post('/imoveis', [PropertyManagementController::class, 'store'])->name('properties.store');
    Route::get('/imoveis/{property:slug}/editar', [PropertyManagementController::class, 'edit'])->name('properties.edit');
    Route::put('/imoveis/{property:slug}', [PropertyManagementController::class, 'update'])->name('properties.update');
    Route::delete('/imoveis/{property:slug}', [PropertyManagementController::class, 'destroy'])->name('properties.destroy');
    Route::delete('/imoveis/{property:slug}/fotos/{image}', [PropertyManagementController::class, 'destroyImage'])
        ->name('properties.images.destroy');
    Route::get('/solicitacoes-visita', PropertyInquiryIndexController::class)
    ->name('inquiries.index');
});

Route::get('/imoveis/{property:slug}', PropertyShowController::class)->name('properties.show');
Route::post('/imoveis/{property:slug}/interesses', PropertyInquiryController::class)
    ->name('properties.inquiries.store');