<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;

/*Auth*/
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/login',    [AuthController::class, 'login'])->name('auth.login');

/* Public blog reading*/
Route::get('/posts',                 [PostController::class, 'index']);
Route::get('/posts/paginated',       [PostController::class, 'paginated']);
Route::get('/posts/{id}',            [PostController::class, 'show']);

/* Public comments for a post*/
Route::get('/posts/{postId}/comments', [CommentController::class, 'getByPost']);

Route::middleware('auth:sanctum')->group(function () {

    // Profile
    Route::get('/profile',  [AuthController::class, 'profile']);
    Route::put('/profile',  [AuthController::class, 'update']);
    Route::post('/logout',  [AuthController::class, 'logout']);

  /*post crud*/
    Route::post('/posts',              [PostController::class, 'store']);
    Route::put('/posts/{id}',          [PostController::class, 'update']);
    Route::delete('/posts/{id}',       [PostController::class, 'destroy']);
/*comment*/
    Route::post('/comments',              [CommentController::class, 'store']);
    Route::put('/comments/{id}',          [CommentController::class, 'update']);
    Route::delete('/comments/{id}',       [CommentController::class, 'destroy']);
});


Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

       /*post*/
        Route::get('/posts',              [PostController::class, 'index']);
        Route::get('/posts/{id}',         [PostController::class, 'show']);
        Route::post('/posts',             [PostController::class, 'store']);
        Route::put('/posts/{id}',         [PostController::class, 'update']);
        Route::delete('/posts/{id}',      [PostController::class, 'destroy']);

      /*Category*/
        Route::get('/categories',              [CategoryController::class, 'index']);
        Route::post('/categories',             [CategoryController::class, 'store']);
        Route::put('/categories/{id}',         [CategoryController::class, 'update']);
        Route::delete('/categories/{id}',      [CategoryController::class, 'destroy']);

       Route::get('/comments',                [CommentController::class, 'index']);
        Route::get('/comments/pending',        [CommentController::class, 'pending']);
        Route::put('/comments/{id}',           [CommentController::class, 'update']);
        Route::delete('/comments/{id}',        [CommentController::class, 'destroy']);
        Route::post('/comments/{id}/approve',  [CommentController::class, 'approve']);
 });
