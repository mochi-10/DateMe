<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public Routes
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Authentication Routes

    // Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.login');
    Route::post('/login', [LoginController::class, 'login']);

    // Registration Routes
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('auth.register');
    Route::post('/register', [RegisterController::class, 'register']);




// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/welcome', [HomeController::class, 'index'])->name('home');
    Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');
    Route::post('/matches', [MatchController::class, 'store'])->name('matches.store');
    Route::get('/find-your-match', [MatchController::class, 'findYourMatch'])->name('find-your-match');
    Route::get('/faqs', [HomeController::class, 'faqs'])->name('faqs.manageFaqs');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    // Route::post('/profile', [ProfileController::class, 'signUp'])->name('register');

    Route::get('/about', [HomeController::class, 'about'])->name('about.manageAbout');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact.manageContact');
    Route::get('/details', [HomeController::class, 'details'])->name('details.manageDetails');
    Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery.manageGallery');
}); // End of auth middleware group

// Backend Routes - Admin Panel

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.profile.dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'adminEdit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'adminUpdate'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::get('/browse', [profileController::class, 'browseprofiles'])->name('browse');

    // User Management
    Route::resource('users', UserController::class)->except(['show']);

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings');

    // Add more admin routes here as needed

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
