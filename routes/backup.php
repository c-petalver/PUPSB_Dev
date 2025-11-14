<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'middleware' => ['web', 'auth:admin']], function () {
    Route::get('/backup', [App\Http\Controllers\Admin\BackupController::class, 'index'])->name('admin.backup');
    Route::post('/backup/download', [App\Http\Controllers\Admin\BackupController::class, 'backup'])->name('admin.backup.download');
    Route::post('/backup/restore', [App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('admin.backup.restore');
});
