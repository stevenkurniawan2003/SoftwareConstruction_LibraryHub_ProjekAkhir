<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoanController;

Route::post(
    '/loans',
    [LoanController::class,'borrow']
);
Route::get(
    '/loans',
    [LoanController::class,'index']
);
Route::put(
    '/loans/{id}/return',
    [LoanController::class,'returnBook']
);

