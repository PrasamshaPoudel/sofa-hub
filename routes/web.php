<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Demo Routes for Sofa Hub Admin Dashboard
// Super Admin Demo Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::get('/branches', function () {
        return view('admin.branches');
    })->name('branches');
    
    Route::get('/raw-materials', function () {
        return view('admin.raw-materials');
    })->name('raw-materials');
    
    Route::get('/manufacturing', function () {
        return view('admin.manufacturing');
    })->name('manufacturing');
    
    Route::get('/inventory', function () {
        return view('admin.inventory');
    })->name('inventory');
    
    Route::get('/sales', function () {
        return view('admin.sales');
    })->name('sales');
    
    Route::get('/invoices', function () {
        return view('admin.invoices');
    })->name('invoices');
    
    
    Route::get('/reports', function () {
        return view('admin.reports');
    })->name('reports');
    
    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('settings');
});

// Branch Admin Demo Routes
Route::prefix('branch')->name('branch.')->group(function () {
    Route::get('/dashboard', function () {
        return view('branch.dashboard');
    })->name('dashboard');
    
    Route::get('/raw-materials', function () {
        return view('branch.raw-materials');
    })->name('raw-materials');
    
    Route::get('/manufacturing', function () {
        return view('branch.manufacturing');
    })->name('manufacturing');
    
    Route::get('/inventory', function () {
        return view('branch.inventory');
    })->name('inventory');
    
    Route::get('/sales', function () {
        return view('branch.sales');
    })->name('sales');
    
    Route::get('/invoices', function () {
        return view('branch.invoices');
    })->name('invoices');
    
    Route::get('/reports', function () {
        return view('branch.reports');
    })->name('reports');
    
    Route::get('/settings', function () {
        return view('branch.settings');
    })->name('settings');
});
