<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterItemsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Auth::routes();

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home');

/*
| Master Items
*/
Route::prefix('master-items')->controller(MasterItemsController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/search', 'search');
    Route::get('/export/excel', 'exportExcel');               // download Excel
    Route::get('/form/{method}/{id?}', 'formView');
    Route::post('/form/{method}/{id?}', 'formSubmit');
    Route::get('/view/{kode}', 'singleView');
    Route::get('/delete/{id}', 'delete');
    Route::get('/update-random-data', 'updateRandomData');
});

/*
| Kategori Items (many-to-many dengan Master Items)
*/
Route::prefix('categories')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/search', 'search');
    Route::get('/form/{method}/{id?}', 'formView');
    Route::post('/form/{method}/{id?}', 'formSubmit');
    Route::get('/view/{id}', 'singleView');
    Route::get('/view/{id}/pdf', 'downloadPdf');              // download PDF detail
    Route::get('/delete/{id}', 'delete');
});
