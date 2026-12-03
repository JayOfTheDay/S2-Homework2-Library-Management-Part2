@extends('layouts.app')

@section('title', 'Members')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 page-title mb-0">
            Members <span class="badge text-bg-secondary">{{ $members->total() }}</span>
        </h1>
        <a href="{{ route('members.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus"></i> New member
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                               placeholder="Search by name or member code" aria-label="Search by name or member code">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-success w-100">Search</button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td class="text-body-secondary text-nowrap">{{ $member->member_code }}</td>
                            <td class="fw-semibold">{{ $member->name }}</td>
                            <td>{{ $member->email ?? '-' }}</td>
                            <td class="text-nowrap">{{ $member->phone ?? '-' }}</td>
                            <td class="text-nowrap">{{ $member->joined_date->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-5">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                No members match your search.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if ($members->total() > 0)
                <div class="mt-3">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
