@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 fw-semibold mb-3">About RUPP Library</h1>
                    <p>
                        RUPP Library is a small library management system built with Laravel 12, PostgreSQL and
                        Bootstrap 5 for the Web &amp; Cloud Technology course at the Faculty of Engineering, RUPP.
                    </p>

                    <h2 class="h5 fw-semibold mt-4">Database design</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                            <tr><th>Table</th><th>Primary key</th><th>Columns</th></tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="fw-semibold">books</td><td>book_id</td>
                                <td>isbn (unique), title, author, category, published_year, copies_available, shelf</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">members</td><td>member_id</td>
                                <td>member_code (unique), name, email (unique), phone, joined_date</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">borrowings</td><td>borrowing_id</td>
                                <td>book_id (FK), member_id (FK), borrow_date, due_date, return_date</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="mb-0 text-body-secondary">
                        One book can be borrowed many times and one member can make many borrowings, so books and
                        members have a many-to-many relationship through <code>borrowings</code>. Deleting a book
                        also deletes its borrowings (ON DELETE CASCADE).
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
