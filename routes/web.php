<?php

use App\Http\Controllers\PropertyCatalogController;
use App\Http\Controllers\PropertyInquiryController;
use App\Http\Controllers\PropertyManagementController;
use App\Http\Controllers\PropertyShowController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', PropertyCatalogController::class)->name('properties.index');

Route::get('/imoveis/novo', [PropertyManagementController::class, 'create'])->name('properties.create');
Route::post('/imoveis', [PropertyManagementController::class, 'store'])->name('properties.store');
Route::get('/imoveis/{property:slug}/editar', [PropertyManagementController::class, 'edit'])->name('properties.edit');
Route::put('/imoveis/{property:slug}', [PropertyManagementController::class, 'update'])->name('properties.update');
Route::delete('/imoveis/{property:slug}', [PropertyManagementController::class, 'destroy'])->name('properties.destroy');
Route::delete('/imoveis/{property:slug}/fotos/{image}', [PropertyManagementController::class, 'destroyImage'])
    ->name('properties.images.destroy');
Route::post('/imoveis/{property:slug}/interesses', PropertyInquiryController::class)
    ->name('properties.inquiries.store');

Route::get('/imoveis/{property:slug}', PropertyShowController::class)->name('properties.show');