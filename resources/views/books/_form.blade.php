{{-- Shared by create and edit. novalidate lets Laravel's server-side errors show under each field. --}}
@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label for="isbn" class="form-label">ISBN <span class="required">*</span></label>
        <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}"
               class="form-control @error('isbn') is-invalid @enderror" placeholder="978-0-13-468599-1" required>
        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label">Category <span class="required">*</span></label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $book->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="title" class="form-label">Title <span class="required">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}"
               class="form-control @error('title') is-invalid @enderror" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label">Author <span class="required">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}"
                   class="form-control @error('author') is-invalid @enderror" required>
            @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-6 col-md-3">
        <label for="published_year" class="form-label">Year <span class="required">*</span></label>
        <input type="number" id="published_year" name="published_year"
               value="{{ old('published_year', $book->published_year) }}"
               class="form-control @error('published_year') is-invalid @enderror" required>
        @error('published_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-6 col-md-3">
        <label for="copies_available" class="form-label">Copies <span class="required">*</span></label>
        <input type="number" id="copies_available" name="copies_available"
               value="{{ old('copies_available', $book->copies_available ?? 1) }}"
               class="form-control @error('copies_available') is-invalid @enderror" required>
        @error('copies_available') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="shelf" class="form-label">Shelf</label>
        <input type="text" id="shelf" name="shelf" value="{{ old('shelf', $book->shelf) }}"
               class="form-control @error('shelf') is-invalid @enderror" placeholder="A-01">
        @error('shelf') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-success"><i class="bi bi-plus-square"></i> Save</button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
