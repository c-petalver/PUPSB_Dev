<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardStatisticsController;
use App\Http\Controllers\Api\PublicKeyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Dashboard Statistics Route
Route::get('/dashboard-statistics', [DashboardStatisticsController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Public Key Management Routes
|--------------------------------------------------------------------------
*/

// Public routes for key verification (no authentication required)
Route::prefix('keys')->group(function () {
    Route::get('/public', [PublicKeyController::class, 'getCurrentPublicKey'])->name('api.keys.current');
    Route::get('/public/{keyId}', [PublicKeyController::class, 'getPublicKeyById'])->name('api.keys.by-id');
    Route::get('/jwks', [PublicKeyController::class, 'getJWKSet'])->name('api.keys.jwks');
});

// Protected routes for key management (admin only)
Route::middleware(['secure.token', 'auth:admin'])->prefix('admin/keys')->group(function () {
    Route::get('/', [PublicKeyController::class, 'listKeys'])->name('api.admin.keys.list');
    Route::post('/{keyId}/revoke', [PublicKeyController::class, 'revokeKey'])->name('api.admin.keys.revoke');
});

/*
|--------------------------------------------------------------------------
| JWT Token Management Routes  
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\AuthTokenController;

// User token information (requires web session authentication)
Route::middleware(['web', 'auth:admin'])->prefix('auth')->group(function () {
    Route::get('/token', [AuthTokenController::class, 'getTokenInfo'])->name('api.auth.token');
    Route::post('/token/refresh', [AuthTokenController::class, 'refreshToken'])->name('api.auth.token.refresh');
});
