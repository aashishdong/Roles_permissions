<?php

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolePermission;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //permissions
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('/permissions/edit/{id}', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::post('/permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permissions/delete', [PermissionController::class, 'destroy'])->name('permissions.delete');

    //Roles
    Route::get('/roles', [RolePermission::class, 'index'])->name('roles.index');
    Route::get('/roles/create', [RolePermission::class, 'create'])->name('roles.create');
    Route::post('/roles/store', [RolePermission::class, 'store'])->name('roles.store');
    Route::get('/roles/edit/{id}', [RolePermission::class, 'edit'])->name('roles.edit');
    Route::post('/roles/{id}', [RolePermission::class, 'update'])->name('roles.update');
    Route::delete('/roles/delete', [RolePermission::class, 'destroy'])->name('roles.delete');


});

require __DIR__.'/auth.php';
