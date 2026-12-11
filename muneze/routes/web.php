<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ProviderProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceRequestController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

// ---------- Login system ----------
Route::post('/api/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/api/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/api/logout', [AuthController::class, 'logout']);
Route::get('/api/user', [AuthController::class, 'me']);

// ---------- Public data ----------
Route::get('/api/categories', function () {
    return Category::withCount([
        'providerProfiles as providers' => fn ($q) => $q->where('status', 'approved'),
    ])->orderBy('name')->get(['id', 'name']);
});
Route::get('/api/providers', [ProviderController::class, 'index']);
Route::get('/api/providers/{id}', [ProviderController::class, 'show']);

// ---------- Any logged-in user ----------
Route::middleware('role:customer,provider,admin')->group(function () {
    Route::put('/api/account', [AccountController::class, 'update']);
    Route::put('/api/account/password', [AccountController::class, 'password']);
});

// ---------- Customer only ----------
Route::middleware('role:customer')->group(function () {
    Route::get('/api/customer/dashboard', [DashboardController::class, 'customer']);
    Route::post('/api/requests', [ServiceRequestController::class, 'store']);
    Route::put('/api/requests/{serviceRequest}/cancel', [ServiceRequestController::class, 'cancel']);
    Route::post('/api/requests/{serviceRequest}/review', [ReviewController::class, 'store']);
});

// ---------- Provider only ----------
Route::middleware('role:provider')->group(function () {
    Route::get('/api/provider/dashboard', [DashboardController::class, 'provider']);
    Route::put('/api/provider/profile', [ProviderProfileController::class, 'update']);
    Route::put('/api/requests/{serviceRequest}/status', [ServiceRequestController::class, 'status']);
});

// ---------- Admin only ----------
Route::middleware('role:admin')->group(function () {
    Route::get('/api/admin/dashboard', [DashboardController::class, 'admin']);
    Route::put('/api/admin/providers/{providerProfile}/status', [DashboardController::class, 'setProviderStatus']);

    Route::get('/api/admin/providers', [AdminController::class, 'providers']);
    Route::get('/api/admin/customers', [AdminController::class, 'customers']);
    Route::get('/api/admin/requests', [AdminController::class, 'requests']);

    Route::get('/api/admin/categories', [AdminController::class, 'categories']);
    Route::post('/api/admin/categories', [AdminController::class, 'storeCategory']);
    Route::put('/api/admin/categories/{category}', [AdminController::class, 'updateCategory']);
    Route::delete('/api/admin/categories/{category}', [AdminController::class, 'destroyCategory']);
});

// ---------- Posts (practice, from before) ----------
Route::get('/api/posts', [PostController::class, 'index']);
Route::post('/api/posts', [PostController::class, 'store']);
Route::put('/api/posts/{post}', [PostController::class, 'update']);
Route::delete('/api/posts/{post}', [PostController::class, 'destroy']);

// ---------- Every other link shows the Vue app (keep this LAST) ----------
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '^(?!api).*$');