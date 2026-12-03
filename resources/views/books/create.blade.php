@extends('layouts.app')

@section('title', 'New book')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0"><i class="bi bi-plus-lg"></i> New book</h1>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('books.store') }}" novalidate>
                        @include('books._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
