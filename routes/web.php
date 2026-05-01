<?php

use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertyImageController;
use App\Http\Controllers\Admin\PropertyTypeController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GuestAuthController;
use App\Http\Controllers\ReservationController;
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

// Frontend Routes
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/property/{id}', [FrontendController::class, 'propertyDetails'])->name('property.details');
Route::get('/search', [FrontendController::class, 'search'])->name('property.search');
Route::get('/stays', [FrontendController::class, 'stays'])->name('stays');
Route::post('/search-ajax', [FrontendController::class, 'searchAjax'])->name('property.search.ajax');

Route::middleware('guest')->group(function () {
    Route::get('/register', [GuestAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [GuestAuthController::class, 'register']);
    Route::get('/login', [GuestAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [GuestAuthController::class, 'login']);
});

Route::post('/logout', [GuestAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/my-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/property/{id}/reserve', [ReservationController::class, 'store'])
        ->whereNumber('id')
        ->name('property.reserve.store');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// Protected Admin Routes
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Properties Management
    Route::resource('properties', PropertyController::class);
    Route::post('properties/{property}/toggle-featured', [PropertyController::class, 'toggleFeatured'])
        ->name('properties.toggle-featured');
    Route::post('properties/bulk-action', [PropertyController::class, 'bulkAction'])
        ->name('properties.bulk-action');

    // Property Images Management
    Route::resource('property-images', PropertyImageController::class)
        ->except(['index', 'show']);
    Route::post('property-images/{propertyImage}/set-primary', [PropertyImageController::class, 'setPrimary'])
        ->name('property-images.set-primary');
    Route::post('property-images/reorder', [PropertyImageController::class, 'reorder'])
        ->name('property-images.reorder');

    // Locations Management
    Route::resource('locations', LocationController::class);

    // Property Types Management
    Route::resource('property-types', PropertyTypeController::class);

    // Amenities Management
    Route::resource('amenities', AmenityController::class);

    // Users Management
    Route::resource('users', UserController::class);

    // Analytics
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics');

    Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
});
