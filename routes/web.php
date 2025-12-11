<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowController;

Route::get('/', function () {
    return redirect('/books');
});

Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);
Route::resource('borrows', BorrowController::class);

Route::post('borrows/{borrow}/return', [BorrowController::class, 'return'])->name('borrows.return');
