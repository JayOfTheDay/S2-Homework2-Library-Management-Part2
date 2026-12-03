@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
        <h1 class="display-6 fw-semibold">Welcome to RUPP Library</h1>
        <p class="lead text-body-secondary mb-4">Manage books, members and borrowings for the Faculty of Engineering library.</p>
        <a href="{{ route('books.index') }}" class="btn btn-success me-2"><i class="bi bi-book"></i> Browse books</a>
        <a href="{{ route('members.index') }}" class="btn btn-outline-success"><i class="bi bi-people"></i> View members</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['Books', $bookCount, 'bi-book', 'success'],
            ['Copies on shelf', $copyCount, 'bi-stack', 'primary'],
            ['Members', $memberCount, 'bi-people', 'info'],
            ['On loan', $onLoanCount, 'bi-arrow-left-right', 'warning'],
            ['Overdue', $overdueCount, 'bi-exclamation-circle', 'danger'],
        ] as [$label, $value, $icon, $color])
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-{{ $color }} fs-4"><i class="bi {{ $icon }}"></i></div>
                        <div class="fs-3 fw-semibold">{{ $value }}</div>
                        <div class="small text-body-secondary">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 mb-0 fw-semibold">Recently added books</h2>
            <a href="{{ route('books.index') }}" class="small link-success">See all</a>
        </div>
        <ul class="list-group list-group-flush">
            @forelse ($latestBooks as $book)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('books.show', $book) }}" class="fw-semibold text-decoration-none text-body">{{ $book->title }}</a>
                        <div class="small text-body-secondary">{{ $book->author }}</div>
                    </div>
                    @include('books._copies', ['copies' => $book->copies_available])
                </li>
            @empty
                <li class="list-group-item text-body-secondary">No books yet.</li>
            @endforelse
        </ul>
    </div>
@endsection
