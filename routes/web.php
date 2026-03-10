<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/album/{id}', [HomeController::class, 'showAlbum'])->name('album.show');
Route::get('/foto/{id}', [HomeController::class, 'showFoto'])->name('foto.show');
Route::get('/albums', [HomeController::class, 'albums'])->name('albums.index');

use App\Http\Controllers\AuthController;

// User auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin auth
Route::get('/admin/register', [AuthController::class, 'showRegister'])->name('admin.register.form');
Route::post('/admin/register', [AuthController::class, 'register'])->name('admin.register');
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login.form');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login');

// Admin dashboard sample route protected by middleware
Route::middleware(['auth','is_admin'])->group(function () {
    Route::get('/admin', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    // admin albums & photos
    Route::get('/admin/albums', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'index'])->name('admin.albums.index');
    Route::get('/admin/albums/create', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'create'])->name('admin.albums.create');
    Route::post('/admin/albums', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'store'])->name('admin.albums.store');
    Route::get('/admin/albums/{id}/edit', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'edit'])->name('admin.albums.edit');
    Route::put('/admin/albums/{id}', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'update'])->name('admin.albums.update');
    Route::delete('/admin/albums/{id}', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'destroy'])->name('admin.albums.destroy');
    // Fallback POST delete (some servers may not handle method spoofing reliably)
    Route::post('/admin/albums/{id}/delete', [\App\Http\Controllers\Admin\AdminAlbumController::class, 'destroy'])->name('admin.albums.delete');

    Route::get('/admin/photos', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'index'])->name('admin.photos.index');
    Route::get('/admin/photos/create', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'create'])->name('admin.photos.create');
    Route::post('/admin/photos', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'store'])->name('admin.photos.store');
    Route::get('/admin/photos/{id}/edit', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'edit'])->name('admin.photos.edit');
    Route::put('/admin/photos/{id}', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'update'])->name('admin.photos.update');
    Route::delete('/admin/photos/{id}', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'destroy'])->name('admin.photos.destroy');
    // Fallback POST delete (some servers may not handle method spoofing reliably)
    Route::post('/admin/photos/{id}/delete', [\App\Http\Controllers\Admin\AdminPhotoController::class, 'destroy'])->name('admin.photos.delete');

    Route::delete('/admin/comments/{id}', [\App\Http\Controllers\Admin\AdminCommentController::class, 'destroy'])->name('admin.comments.delete');
});

// User routes (authenticated)
Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', [\App\Http\Controllers\UserPhotoController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/photos/create', [\App\Http\Controllers\UserPhotoController::class, 'create'])->name('user.photos.create');
    Route::post('/user/photos', [\App\Http\Controllers\UserPhotoController::class, 'store'])->name('user.photos.store');
    Route::get('/user/photos/{id}/edit', [\App\Http\Controllers\UserPhotoController::class, 'edit'])->name('user.photos.edit');
    Route::put('/user/photos/{id}', [\App\Http\Controllers\UserPhotoController::class, 'update'])->name('user.photos.update');
    Route::delete('/user/photos/{id}', [\App\Http\Controllers\UserPhotoController::class, 'destroy'])->name('user.photos.destroy');

    // comments & likes
    Route::post('/foto/{id}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('foto.comments.store');
    Route::delete('/comments/{id}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('foto.comments.destroy');
    Route::post('/foto/{id}/like', [\App\Http\Controllers\LikeController::class, 'toggle'])->name('foto.like.toggle');
});
