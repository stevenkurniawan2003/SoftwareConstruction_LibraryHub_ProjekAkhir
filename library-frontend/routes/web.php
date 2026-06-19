<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BooksController;

    Route::get(
        '/',
        [AuthController::class,'loginForm']
    );

    Route::post(
        '/login',
        [AuthController::class,'login']
    );

    Route::get(
        '/dashboard',
        [DashboardController::class,'index']
    );

    Route::get(
        '/books',
        [BookController::class,'index']
    );

    Route::post(
        '/books/{id}/borrow',
        [BookController::class,'borrow']
    );

    Route::get(
        '/loans',
        [LoanController::class,'index']
    );

    Route::post(
        '/loans/{id}/return',
        [LoanController::class,'returnBook']
    );

    Route::get(
        '/register',
        [AuthController::class,'registerForm']
    );

    Route::post(
        '/register',
        [AuthController::class,'register']
    );

    Route::post(
        '/logout',
        [AuthController::class,'logout']
    );

    Route::get(
        '/admin/categories',
        [CategoryController::class,'index']
    );

    Route::post(
        '/admin/categories',
        [CategoryController::class,'store']
    );

    Route::delete(
        '/admin/categories/{id}',
        [CategoryController::class,'destroy']
    );

    Route::get(
        '/admin/books',
        [BooksController::class,'index']
    );

    Route::post(
        '/admin/books',
        [BooksController::class,'store']
    );

    Route::delete(
        '/admin/books/{id}',
        [BooksController::class,'destroy']
    );

    Route::get(
        '/admin/books/{id}/edit',
        [BooksController::class,'edit']
    );

    Route::put(
        '/admin/books/{id}',
        [BooksController::class,'update']
    );

    Route::get(
        '/admin/categories/{id}/edit',
        [CategoryController::class,'edit']
    );

    Route::put(
        '/admin/categories/{id}',
        [CategoryController::class,'update']
    );
