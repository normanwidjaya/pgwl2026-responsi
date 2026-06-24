<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', [PageController::class, 'landingpage'])->name('home');
Route::get('/peta', [FeatureController::class, 'index'])->name('peta');
Route::get('/tabel', [PageController::class, 'tabel'])->name('tabel');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::match(['put', 'post'], '/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// API routes for CRUD
Route::get('/api/features', [FeatureController::class, 'all']);
Route::post('/api/features', [FeatureController::class, 'store']);
Route::get('/api/features/{feature}', [FeatureController::class, 'show']);
Route::put('/api/features/{feature}', [FeatureController::class, 'update']);
Route::delete('/api/features/{feature}', [FeatureController::class, 'destroy']);

// GeoJSON API endpoints (for map auto-refresh)
Route::get('/api/points', [ApiController::class, 'geojsonPoints'])->name('geojson.points');
Route::get('/api/polylines', [ApiController::class, 'geojsonPolylines'])->name('geojson.polylines');
Route::get('/api/polygons', [ApiController::class, 'geojsonPolygons'])->name('geojson.polygons');

// Storage fallback — bypass symlink issue on Windows PHP built-in server
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) abort(404);
    return response()->file($fullPath);
})->where('path', '.*');
