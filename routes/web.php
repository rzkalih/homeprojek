<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Public\ActivityController as PublicActivityController;
use App\Http\Controllers\Public\TransactionController as PublicTransactionController;




Route::get('/', function () {
    return view('publik/dashboard/homepage');
});



Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {

        Route::resource('activities', ActivityController::class);
    });


Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('transactions', TransactionController::class)
            ->only(['index', 'create', 'store', 'destroy']);
    });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', function () {
        if (auth()->user()->email !== config('admin.email')) {
            abort(403);
        }

        return view('admin.dashboard.adminpage');
    })->name('admin.dashboard');
});

Route::get('/activities', [PublicActivityController::class, 'index'])
    ->name('public.activities.index');

Route::get('/activities/{id}', [PublicActivityController::class, 'show'])
    ->name('public.activities.show');
//route export pdf
Route::get('/transactions/export/pdf', [TransactionController::class, 'exportPdf'])
    ->name('transactions.export.pdf');

//route export excel
Route::get(
    '/transactions/export/excel',
    [TransactionController::class, 'exportExcel']
)->name('transactions.export.excel');



Route::get('/transactions', [PublicTransactionController::class, 'index'])
    ->name('public.transactions.index');
