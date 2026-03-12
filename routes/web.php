<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolePermission;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::prefix('profile')->name('profile.')->group(function () {

        Route::get('/{id}', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    //amdin
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/approve/{post}', [AdminController::class, 'approved'])->name('approve');
        Route::post('/decline/{post}', [AdminController::class, 'declined'])->name('decline');
    });

    //permissions
    Route::prefix('permissions')->name('permissions.')->group(function () {

        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('/create', [PermissionController::class, 'create'])->name('create');
        Route::post('/store', [PermissionController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PermissionController::class, 'edit'])->name('edit');
        Route::post('/{id}', [PermissionController::class, 'update'])->name('update');
        Route::delete('/delete', [PermissionController::class, 'destroy'])->name('delete');
    });

    //Roles
    Route::prefix('roles')->name('roles.')->group(function () {

        Route::get('/', [RolePermission::class, 'index'])->name('index');
        Route::get('/create', [RolePermission::class, 'create'])->name('create');
        Route::post('/store', [RolePermission::class, 'store'])->name('store');
        Route::get('/edit/{id}', [RolePermission::class, 'edit'])->name('edit');
        Route::post('/{id}', [RolePermission::class, 'update'])->name('update');
        Route::delete('/delete', [RolePermission::class, 'destroy'])->name('delete');
    });


    //Users
    Route::prefix('users')->name('users.')->group(function () {

        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::post('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('', [UserController::class, 'destroy'])->name('delete');
    });
    Route::prefix('posts')->name('posts.')->group(function () {

        Route::get('/', [PostController::class, 'index'])->name('index');
        Route::get('/create', [PostController::class, 'create'])->name('create');
        Route::post('/store', [PostController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PostController::class, 'edit'])->name('edit');
        Route::post('/{id}', [PostController::class, 'update'])->name('update');
        Route::delete('/delete', [PostController::class, 'destroy'])->name('delete');
    });
    //public_post


        Route::get('/public-post', [PostController::class, 'index'])->name('posts.approve');
        Route::get('/public-post/{id}', [PostController::class, 'show'])->name('posts.show');

});

require __DIR__ . '/auth.php';
