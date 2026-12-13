<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminProviderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AdminServiceRequestController;
use App\Http\Controllers\ProviderProfileController;
use App\Http\Controllers\ProviderSkillController;
use App\Http\Controllers\ProviderServiceController;
use App\Http\Controllers\ProviderServiceRequestController;
use App\Http\Controllers\CustomerServiceController;
use App\Http\Controllers\CustomerServiceRequestController;
use App\Http\Controllers\CustomerReviewController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Service;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $categories = Category::latest()
        ->take(6)
        ->get();

    $services = Service::where('status', 'active')
        ->whereHas('provider.providerProfile', function ($query) {
            $query->where('status_verifikasi', 'verified');
        })
        ->with([
            'provider.providerProfile',
            'category',
            'skills',
        ])
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact(
        'categories',
        'services'
    ));
});

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::get('/customer/dashboard', [DashboardController::class, 'customer'])
    ->middleware(['auth', 'role:customer'])
    ->name('customer.dashboard');

Route::get('/provider/dashboard', [DashboardController::class, 'provider'])
    ->middleware(['auth', 'role:provider'])
    ->name('provider.dashboard');

Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| Test Role
|--------------------------------------------------------------------------
*/

Route::get('/test-role', function () {
    return 'Kamu berhasil melewati middleware role.';
})->middleware(['auth', 'role:customer']);


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Category
        Route::resource('categories', CategoryController::class);

        // Skill
        Route::resource('skills', SkillController::class);

        // User
        Route::resource('users', AdminUserController::class)
            ->only(['index', 'destroy']);

        // Provider Verification
        Route::get('/providers', [AdminProviderController::class, 'index'])
            ->name('providers.index');

        Route::patch('/providers/{user}/verify', [AdminProviderController::class, 'verify'])
            ->name('providers.verify');

        Route::patch('/providers/{user}/reject', [AdminProviderController::class, 'reject'])
            ->name('providers.reject');

        // Service
        Route::resource('services', ServiceController::class);

        // Service Request
        Route::get('/service-requests', [AdminServiceRequestController::class, 'index'])
            ->name('service-requests.index');
    });


/*
|--------------------------------------------------------------------------
| Provider Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:provider'])
    ->prefix('provider')
    ->name('provider.')
    ->group(function () {

        // Profile
        Route::get('/profile', [ProviderProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProviderProfileController::class, 'update'])
            ->name('profile.update');

        // Skill
        Route::get('/skills', [ProviderSkillController::class, 'index'])
            ->name('skills.index');

        Route::put('/skills', [ProviderSkillController::class, 'update'])
            ->name('skills.update');

        // Service
        Route::resource('services', ProviderServiceController::class)
            ->except(['show']);

        // Service Request
        Route::get('/service-requests', [ProviderServiceRequestController::class, 'index'])
            ->name('service-requests.index');

        Route::patch('/service-requests/{serviceRequest}/accept', [ProviderServiceRequestController::class, 'accept'])
            ->name('service-requests.accept');

        Route::patch('/service-requests/{serviceRequest}/reject', [ProviderServiceRequestController::class, 'reject'])
            ->name('service-requests.reject');

        Route::patch('/service-requests/{serviceRequest}/start', [ProviderServiceRequestController::class, 'start'])
            ->name('service-requests.start');

        Route::patch('/service-requests/{serviceRequest}/complete', [ProviderServiceRequestController::class, 'complete'])
            ->name('service-requests.complete');
    });


/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Service
        Route::get('/services', [CustomerServiceController::class, 'index'])
            ->name('services.index');

        Route::get('/services/{service}', [CustomerServiceController::class, 'show'])
            ->name('services.show');


        // Service Request
        Route::get('/service-requests', [CustomerServiceRequestController::class, 'index'])
            ->name('service-requests.index');

        Route::get('/services/{service}/request', [CustomerServiceRequestController::class, 'create'])
            ->name('service-requests.create');

        Route::post('/services/{service}/request', [CustomerServiceRequestController::class, 'store'])
            ->name('service-requests.store');

        Route::get('/service-requests/{serviceRequest}', [CustomerServiceRequestController::class, 'show'])
            ->name('service-requests.show');

        Route::patch('/service-requests/{serviceRequest}/cancel', [CustomerServiceRequestController::class, 'cancel'])
            ->name('service-requests.cancel');

        Route::patch('/service-requests/{serviceRequest}/confirm', [CustomerServiceRequestController::class, 'confirm'])
            ->name('service-requests.confirm');


        // Review
        Route::get('/service-requests/{serviceRequest}/review', [CustomerReviewController::class, 'create'])
            ->name('reviews.create');

        Route::post('/service-requests/{serviceRequest}/review', [CustomerReviewController::class, 'store'])
            ->name('reviews.store');
    });


/*
|--------------------------------------------------------------------------
| Chat Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->group(function () {

        Route::get('/chat', [ChatController::class, 'index'])
            ->name('chat.index');

        Route::get('/chat/{conversation}', [ChatController::class, 'show'])
            ->name('chat.show');

        Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])
            ->name('chat.send');

        Route::get('/chat/provider/{provider}', [ChatController::class, 'start'])
            ->name('chat.start');
    });

    // Endpoint API untuk praktikum deployment
Route::get('/api/services', function () {
    return \App\Models\Service::all();
});