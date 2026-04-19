<?php

use Illuminate\Support\Facades\Route;

Route::controller(\App\Http\Controllers\API\Master\MasterCoaCategoryController::class)->prefix('master/mastercoacategory')->group(function () {
    Route::get('listdata', 'listdata');
    Route::get('detail/{ms_coa_category_id}', 'detail');
    Route::post('create', 'create');
    Route::post('update/{ms_coa_category_id}', 'update');
    Route::delete('delete/{ms_coa_category_id}', 'delete');
});

Route::controller(\App\Http\Controllers\API\Master\MasterCoaController::class)->prefix('master/mastercoa')->group(function () {
    Route::get('listdata', 'listdata');
    Route::get('detail/{ms_coa_id}', 'detail');
    Route::post('create', 'create');
    Route::post('update/{ms_coa_id}', 'update');
    Route::delete('delete/{ms_coa_id}', 'delete');
});

Route::controller(\App\Http\Controllers\API\TransactionController::class)->prefix('transaction')->group(function () {
    Route::get('listdata', 'listdata');
    Route::get('detail/{tr_transaction_id}', 'detail');
    Route::post('create', 'create');
    Route::post('update/{tr_transaction_id}', 'update');
    Route::delete('delete/{tr_transaction_id}', 'delete');
});

Route::controller(\App\Http\Controllers\API\DashboardController::class)->prefix('dashboard')->group(function () {
    Route::get('getdata', 'getdata');
});

Route::controller(\App\Http\Controllers\API\Report\ProfitLossController::class)->prefix('report/profit-loss')->group(function () {
    Route::get('listdata', 'listdata');
    Route::get('export', 'export');
});
