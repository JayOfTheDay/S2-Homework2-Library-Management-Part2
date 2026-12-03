<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'bookCount' => Book::count(),
        'copyCount' => Book::sum('copies_available'),
        'memberCount' => Member::count(),
        'onLoanCount' => Borrowing::whereNull('return_date')->count(),
        'overdueCount' => Borrowing::whereNull('return_date')->whereDate('due_date', '<', today())->count(),
        'latestBooks' => Book::latest('book_id')->take(5)->get(),
    ]);
})->name('home');

Route::view('/about', 'about')->name('about');

Route::resource('books', BookController::class);
Route::resource('members', MemberController::class)->only(['index', 'create', 'store']);
