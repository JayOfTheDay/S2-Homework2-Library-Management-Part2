@extends('layouts.app')

@section('title', 'New member')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0"><i class="bi bi-person-plus"></i> New member</h1>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('members.store') }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="member_code" class="form-label">Member code</label>
                                <input type="text" id="member_code" value="{{ $nextCode }}" class="form-control" disabled>
                                <div class="form-text">Given automatically.</div>
                            </div>

                            <div class="col-md-8">
                                <label for="name" class="form-label">Name <span class="required">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="name@student.rupp.edu.kh">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                           class="form-control @error('phone') is-invalid @enderror" placeholder="012 345 678">
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="joined_date" class="form-label">Joined date <span class="required">*</span></label>
                                <input type="date" id="joined_date" name="joined_date"
                                       value="{{ old('joined_date', $member->joined_date?->format('Y-m-d')) }}"
                                       class="form-control @error('joined_date') is-invalid @enderror" required>
                                @error('joined_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-success"><i class="bi bi-plus-square"></i> Save</button>
                            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
