@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="link-success">Books</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $book->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <span class="badge badge-category mb-2">{{ $book->category }}</span>
                    <h1 class="h4 fw-semibold mb-1">{{ $book->title }}</h1>
                    <p class="text-body-secondary mb-3">{{ $book->author }}</p>

                    <dl class="row mb-0">
                        <dt class="col-5 fw-normal text-body-secondary">ISBN</dt>
                        <dd class="col-7">{{ $book->isbn }}</dd>
                        <dt class="col-5 fw-normal text-body-secondary">Year</dt>
                        <dd class="col-7">{{ $book->published_year }}</dd>
                        <dt class="col-5 fw-normal text-body-secondary">Copies</dt>
                        <dd class="col-7">@include('books._copies', ['copies' => $book->copies_available])</dd>
                        <dt class="col-5 fw-normal text-body-secondary">Shelf</dt>
                        <dd class="col-7">{{ $book->shelf ?? '-' }}</dd>
                        <dt class="col-5 fw-normal text-body-secondary">Added</dt>
                        <dd class="col-7 mb-0">{{ $book->created_at?->format('d M Y') }}</dd>
                    </dl>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm"
                            data-bs-toggle="modal" data-bs-target="#deleteBookModal"
                            data-action="{{ route('books.destroy', $book) }}" data-title="{{ $book->title }}">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-link link-secondary btn-sm ms-auto">Back to list</a>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 mb-0 fw-semibold">
                        Borrowing history <span class="badge text-bg-secondary">{{ $book->borrowings->count() }}</span>
                    </h2>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Member</th>
                            <th>Borrowed</th>
                            <th>Due</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($book->borrowings as $borrowing)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $borrowing->member->name }}</div>
                                    <div class="small text-body-secondary">{{ $borrowing->member->member_code }}</div>
                                </td>
                                <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                <td>{{ $borrowing->due_date->format('d M Y') }}</td>
                                <td>
                                    @if ($borrowing->return_date)
                                        <span class="badge text-bg-light border">Returned {{ $borrowing->return_date->format('d M') }}</span>
                                    @elseif ($borrowing->isOverdue())
                                        <span class="badge text-bg-danger">Overdue</span>
                                    @else
                                        <span class="badge text-bg-warning">On loan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">This book has not been borrowed yet.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('books._delete-modal')
@endsection
