<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\BlingController;
use App\Http\Controllers\ConsultingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('consulting')->group(function() {
    Route::get('/cnpj/{cnpj}', [ConsultingController::class, 'getDataByCNPJ']);
    Route::get('/cep/{zip_code}', [ConsultingController::class, 'getDataByCEP']);
    Route::get('/apikey/{api_key}', [ConsultingController::class, 'validateApiKey']);
});


Route::middleware('auth:api')->group(function() {
    Route::get('last-search', [ReportController::class, 'getLastSearch']);
    
    Route::prefix('report')->group(function() {
        Route::get('billing', [ReportController::class, 'getReportBilling']);
        Route::get('billing-state', [ReportController::class, 'getReportBillingState']);
        Route::get('request-state', [ReportController::class, 'getReportRequestState']);
        Route::get('request-marketplace', [ReportController::class, 'getReportRequestByMarketplace']);
        Route::get('request-product-category', [ReportController::class, 'getReportRequestByProductCategory']);
        Route::get('sales-card', [ReportController::class, 'getSalesCard']);
        Route::get('billing-card', [ReportController::class, 'getBillingCard']);
        Route::get('average-ticket-card', [ReportController::class, 'getAverageTicketCard']);
        Route::get('years-line-graphic', [ReportController::class , 'getLastTwoYearsMonthlySales']);
    });
    
    Route::prefix('bling')->group(function() {
        Route::get('products', [BlingController::class, 'getProductsReport']);
        Route::get('all-request', [BlingController::class, 'forceEndOfFileRequest']);
        Route::get('last-request', [BlingController::class, 'forceLastRequest']);
    });
    
    Route::prefix('options')->group(function() {
        Route::get('situations', [ReportController::class, 'getOptionsSituations']);
        Route::get('states', [ReportController::class, 'getOptionsStates']);
        Route::get('marketplaces', [ReportController::class, 'getMarketplacesOptions']);
        Route::get('productBrands', [ReportController::class, 'getProductBrandOptions']);
        Route::get('productCategories', [ReportController::class, 'getProductCategoriesOptions']);
    });

    Route::prefix('admin')->group(function() {
        Route::resource('customers', CustomerController::class)->except(['store', 'create', 'update', 'destroy', 'edit', 'inactivateCron']);
        Route::post('/inactivate/company/{company}', [CustomerController::class, 'inactivateCron' ]);
        Route::post('/activate/company/{company}', [CustomerController::class, 'activateCron' ]);
        Route::get('/customer/{userId}', [CustomerController::class, 'getCompanyByCustomer' ]);
    });    
    
});
