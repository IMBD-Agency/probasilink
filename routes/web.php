<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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
    $countries = \App\Models\Country::orderBy('name')->get();
    return view('welcome', compact('countries'));
});

Route::get('/registered', function () {
    return view('registered');
})->name('registered');

Auth::routes(['register' => false]);

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/nrb', [App\Http\Controllers\Admin\NrbEstimateController::class, 'index'])->name('nrb.index');
    Route::get('/nrb/create', [App\Http\Controllers\Admin\NrbEstimateController::class, 'create'])->name('nrb.create');
    Route::post('/nrb', [App\Http\Controllers\Admin\NrbEstimateController::class, 'store'])->name('nrb.store');
    Route::get('/nrb/{nrbEstimate}/edit', [App\Http\Controllers\Admin\NrbEstimateController::class, 'edit'])->name('nrb.edit');
    Route::put('/nrb/{nrbEstimate}', [App\Http\Controllers\Admin\NrbEstimateController::class, 'update'])->name('nrb.update');
    Route::delete('/nrb/{nrbEstimate}', [App\Http\Controllers\Admin\NrbEstimateController::class, 'destroy'])->name('nrb.destroy');

    // Member Management
    Route::get('/members', [App\Http\Controllers\Admin\NetworkMemberController::class, 'index'])->name('members.index');
    Route::delete('/members/{networkMember}', [App\Http\Controllers\Admin\NetworkMemberController::class, 'destroy'])->name('members.destroy');
});

Route::get('/api/nrb-estimates', [App\Http\Controllers\Admin\NrbEstimateController::class, 'apiIndex']);

// Network Member Registration
Route::post('/join-network', [App\Http\Controllers\NetworkMemberController::class, 'store'])->name('network.register');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
