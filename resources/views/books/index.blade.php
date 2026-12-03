@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 page-title mb-0">
            Books <span class="badge text-bg-secondary">{{ $books->total() }}</span>
        </h1>
        <a href="{{ route('books.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> New book
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- Search + category filter (GET so the URL can be shared / paginated) --}}
            <form method="GET" action="{{ route('books.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                               placeholder="Search by title or author" aria-label="Search by title or author">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select" aria-label="Category">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-success w-100">Filter</button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>ISBN</th>
                        <th>Title / Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th class="text-end">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="text-body-secondary text-nowrap">{{ $book->isbn }}</td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="small text-body-secondary">{{ $book->author }}</div>
                            </td>
                            <td><span class="badge badge-category">{{ $book->category }}</span></td>
                            <td>{{ $book->published_year }}</td>
                            <td>@include('books._copies', ['copies' => $book->copies_available])</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary btn-icon"
                                   title="View" aria-label="View {{ $book->title }}"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-secondary btn-icon"
                                   title="Edit" aria-label="Edit {{ $book->title }}"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-icon" title="Delete"
                                        aria-label="Delete {{ $book->title }}"
                                        data-bs-toggle="modal" data-bs-target="#deleteBookModal"
                                        data-action="{{ route('books.destroy', $book) }}"
                                        data-title="{{ $book->title }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-body-secondary py-5">
                                <i class="bi bi-journal-x fs-3 d-block mb-2"></i>
                                No books match your search.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if ($books->total() > 0)
                <div class="mt-3">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </div>

    @include('books._delete-modal')
@endsection
