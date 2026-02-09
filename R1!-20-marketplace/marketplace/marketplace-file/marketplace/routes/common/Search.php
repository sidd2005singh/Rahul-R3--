<?php

use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::middleware('ajax')->group(function () {
    Route::get('search/customer', [SearchController::class, 'findCustomer'])->name('search.customer');

    Route::get('search/product', [SearchController::class, 'findProduct'])->name('search.product');

    Route::get('message/search', [SearchController::class, 'findMessage'])->name('message.search');

    Route::get('search/merchant', [SearchController::class, 'findMerchant'])->name('search.merchant');

    Route::get('search/findProduct', [SearchController::class, 'findProductForSelect'])->name('search.findProduct');

    Route::get('search/findInventory', [SearchController::class, 'findInventoryForSelect'])->name('search.findInventory');
}
);
