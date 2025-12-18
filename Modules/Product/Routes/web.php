<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => 'auth'], function () {
    //Print Barcode
    Route::get('/products/print-barcode', 'BarcodeController@printBarcode')->name('barcode.print');
    //Product
    Route::resource('products', 'ProductController');
    //Product Category
    Route::resource('product-categories', 'CategoriesController')->except('create', 'show');

    Route::get('/scan', function () {
        return view('scan');
    })->name('scan');

    Route::post('/scan-barcode', [ScanController::class, 'handle'])
        ->name('scan.barcode');
});

