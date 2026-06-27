<?php

use App\Livewire\AdminEventDetail;
use App\Livewire\AdminOpportunityDetail;
use App\Livewire\AdminRequestDetail;
use App\Livewire\AdminServiceDetail;
use App\Livewire\AdminUsers;
use App\Livewire\AdminUserProfile;
use App\Livewire\CommunityAnalytics;
use App\Livewire\CommunityIntelligence;
use App\Livewire\CommunityMap;
use App\Livewire\DashboardOverview;
use App\Livewire\EventsManager;
use App\Livewire\OpportunitiesManager;
use App\Livewire\PublicLanding;
use App\Livewire\RequestsManager;
use App\Livewire\ServiceDetail;
use App\Livewire\ServicesManager;
use App\Livewire\UserProfile;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicLanding::class)->name('home');
Route::get('services/{service}', ServiceDetail::class)->name('services.detail');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:login');
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:register');
    Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:password')->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:password')->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardOverview::class)->name('dashboard');
    Route::get('intelligence', CommunityIntelligence::class)->name('intelligence');
    Route::get('community-map', CommunityMap::class)->name('community-map');
    Route::get('analytics', CommunityAnalytics::class)->name('analytics');
    Route::get('services', ServicesManager::class)->name('services');
    Route::get('services/{service}/manage', AdminServiceDetail::class)->name('services.manage');
    Route::get('requests', RequestsManager::class)->name('requests');
    Route::get('requests/{request}/manage', AdminRequestDetail::class)->name('requests.manage');
    Route::get('opportunities', OpportunitiesManager::class)->name('opportunities');
    Route::get('opportunities/{opportunity}/manage', AdminOpportunityDetail::class)->name('opportunities.manage');
    Route::get('events', EventsManager::class)->name('events');
    Route::get('events/{event}/manage', AdminEventDetail::class)->name('events.manage');
    Route::get('profile', UserProfile::class)->name('profile');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', AdminUsers::class)->name('users');
    Route::get('users/{user}', AdminUserProfile::class)->name('users.profile');
});
