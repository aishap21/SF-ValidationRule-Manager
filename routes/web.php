<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SalesforceAuthController;
use App\Http\Controllers\ValidationRuleController;

Route::get('/auth/salesforce', [SalesforceAuthController::class, 'redirectToSalesforce']);
Route::get('/auth/salesforce/callback', [SalesforceAuthController::class, 'handleCallback']);
Route::get('/validation-rules', [ValidationRuleController::class, 'index']);
Route::post('/validation-rules/{id}/toggle', [ValidationRuleController::class, 'toggle']);


