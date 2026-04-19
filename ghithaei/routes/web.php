<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FoodCategoryController as AdminFoodCategoryController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\TipController as AdminTipController;
use App\Http\Controllers\Admin\SystemSettingController as AdminSystemSettingController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Patient\Auth\LoginController as PatientLoginController;
use App\Http\Controllers\Patient\Auth\RegisterController as PatientRegisterController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\AlertController as PatientAlertController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\Patient\ReadingController as PatientReadingController;
use App\Http\Controllers\Patient\TipController as PatientTipController;
use App\Http\Controllers\Patient\FoodController as PatientFoodController;
use App\Http\Controllers\Patient\ArticleController as PatientArticleController;

// Locale switching route (must be before other routes)
Route::get('/locale/{locale}', [LocaleController::class, 'switchLocale'])->name('locale.switch');

// Favicon: serve app logo (browsers often request /favicon.ico)
Route::get('/favicon.ico', function () {
    $path = public_path('favicon.ico');
    if (!file_exists($path)) {
        $path = public_path('images/logo/logo-icon.png');
    }
    if (!file_exists($path)) {
        return abort(404);
    }
    return response()->file($path, [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'public, max-age=86400',
    ]);
});

// Welcome Page (Public)
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Generic login route used by Laravel's auth middleware redirect
// Redirects to patient login page by default
Route::get('/login', function () {
    return redirect()->route('patient.login');
})->name('login');

// ===================== ADMIN =====================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['guest:admin'])->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login']);
    });
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
    // GET logout helper (useful for automated/manual testing where POST forms are inconvenient)
    Route::get('/logout', [AdminLoginController::class, 'logout'])->middleware('auth:admin')->name('logout.get');
    Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [AdminProfileController::class, 'updatePassword'])->name('profile.updatePassword');
        Route::resource('food-categories', AdminFoodCategoryController::class)->names('food-categories');
        Route::resource('foods', AdminFoodController::class)->names('foods');
        Route::resource('articles', AdminArticleController::class)->names('articles');
        Route::resource('tips', AdminTipController::class)->names('tips');
        Route::get('/content-import', [App\Http\Controllers\Admin\ContentImportController::class, 'index'])->name('content-import.index');
        Route::post('/content-import/upload', [App\Http\Controllers\Admin\ContentImportController::class, 'upload'])->name('content-import.upload');
        Route::get('/content-import/template/{type}', [App\Http\Controllers\Admin\ContentImportController::class, 'downloadTemplate'])->name('content-import.template');
        Route::get('/system-settings', [AdminSystemSettingController::class, 'index'])->name('system-settings.index');
        Route::put('/system-settings', [AdminSystemSettingController::class, 'update'])->name('system-settings.update');
        Route::get('/patients', [AdminPatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{patient}', [AdminPatientController::class, 'show'])->name('patients.show');
    });
});

// ===================== PATIENT =====================
Route::prefix('patient')->name('patient.')->group(function () {
    Route::middleware(['guest:patient'])->group(function () {
        Route::get('/login', [PatientLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [PatientLoginController::class, 'login']);
        Route::get('/register', [PatientRegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [PatientRegisterController::class, 'register']);
    });
    Route::post('/logout', [PatientLoginController::class, 'logout'])->name('logout');
    // GET logout helper (useful for automated/manual testing where POST forms are inconvenient)
    Route::get('/logout', [PatientLoginController::class, 'logout'])->middleware('auth:patient')->name('logout.get');
    Route::middleware(['auth:patient'])->group(function () {
        Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [PatientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [PatientProfileController::class, 'update'])->name('profile.update');
        Route::get('/readings', [PatientReadingController::class, 'index'])->name('readings.index');
        Route::post('/readings', [PatientReadingController::class, 'store'])->name('readings.store');
        Route::get('/tips', [PatientTipController::class, 'index'])->name('tips.index');
        Route::get('/foods', [PatientFoodController::class, 'index'])->name('foods.index');
        Route::get('/articles', [PatientArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}', [PatientArticleController::class, 'show'])->name('articles.show');
        Route::get('/alerts', [PatientAlertController::class, 'index'])->name('alerts');
    });
});
