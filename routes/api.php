<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TaxController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Api\QuoteController;
use App\Http\Controllers\Api\ReportController;

// Routes Publiques
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Routes Sécurisées (Sanctum)
Route::middleware(['auth:sanctum'])->group(function () {
    // Auth (Pas besoin de compagnie active pour voir son profil ou se déconnecter)
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Gestion des entreprises (Nécessaire pour créer sa première entreprise)
    Route::get('/companies', [\App\Http\Controllers\Api\CompanyController::class, 'index']);
    Route::post('/companies', [\App\Http\Controllers\Api\CompanyController::class, 'store']);
    Route::post('/companies/{company}/switch', [\App\Http\Controllers\Api\CompanyController::class, 'switch']);

    // API Access restricted by plan
    Route::middleware(['plan_feature:api_access'])->group(function () {
        // Potential future external API routes
    });

    // Routes nécessitant une entreprise active
    Route::middleware([\App\Http\Middleware\EnsureActiveCompany::class])->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // API CRUD Resources
        Route::apiResource('clients', ClientController::class);
        Route::apiResource('invoices', InvoiceController::class);
        Route::apiResource('payments', PaymentController::class);
        Route::apiResource('products', ProductController::class);
        Route::apiResource('taxes', TaxController::class);
        Route::apiResource('units', UnitController::class);

        // Feature restricted routes
        Route::middleware(['plan_feature:quotes'])->group(function () {
            Route::apiResource('quotes', QuoteController::class);
        });

        // Additional Invoice Actions
        Route::post('/invoices/{invoice}/send', [InvoiceController::class, 'send']);

        // CSV Export Routes
        Route::get('/reports/invoices/export', [ReportController::class, 'exportInvoices']);
        Route::get('/reports/clients/export', [ReportController::class, 'exportClients']);
        
        Route::put('/companies/current', [\App\Http\Controllers\Api\CompanyController::class, 'update']);
    });
});
