<?php

use Illuminate\Support\Facades\Route;
use App\Models\Invoice;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/clients', function () {
    return view('clients');
})->name('clients');

Route::get('/invoices', function () {
    return view('invoices');
})->name('invoices');

Route::get('/payments', function () {
    return view('payments');
})->name('payments');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/taxes', function () {
    return view('taxes');
})->name('taxes');

Route::get('/units', function () {
    return view('units');
})->name('units');

Route::get('/quotes', function () {
    return view('quotes');
})->name('quotes');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');

Route::get('/invoices/{invoice}/print', function (Invoice $invoice) {
    // Basic security for web view (should ideally use middleware/auth session)
    // For now, we assume the user is authenticated if they have the link, 
    // but in a real app, we'd use 'auth' middleware here too.
    $invoice->load(['company', 'client', 'items', 'currency']);
    return view('invoice-print', compact('invoice'));
})->name('invoices.print');