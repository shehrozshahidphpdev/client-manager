<?php

use App\Http\Controllers\{
    AuthController,
    PermissionController,
    RoleController,
    ClientController,
    UserController
};

use Illuminate\Support\Facades\Route;


Route::view('/vite', 'vite');

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login')->middleware('preventLogin');
Route::post('/login', [AuthController::class, 'login'])->name('account.login');
Route::middleware(['jwt.query'])->group(function () {
    Route::get('/super-admin/impersonate/{id}', [AuthController::class, 'superAdminImpersonate'])->name('userList.login');

    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    // routes for the permissions
    Route::resource('permissions', PermissionController::class);
    Route::get('/permissions/search', [PermissionController::class, 'search'])->name('permissions.search');

    // routes for the roles
    Route::resource('roles', RoleController::class);
    Route::get('/roles/search', [UserController::class, 'search'])->name('roles.search');

    // routes for the users
    Route::resource('users', UserController::class);
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    Route::get('/users/filter-user', [UserController::class, 'filteruser'])->name('users.filter');

    // routes for the clients
    Route::resource('clients', ClientController::class);
});