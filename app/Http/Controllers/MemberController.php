<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $members = Member::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                        ->orWhere('member_code', 'ilike', "%{$search}%");
                });
            })
            ->orderBy('member_id')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create(): View
    {
        return view('members.create', [
            'member' => new Member(['joined_date' => now()]),
            'nextCode' => Member::nextCode(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9 +()-]+$/'],
            'joined_date' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'phone.regex' => 'Use digits, spaces, +, - or brackets only.',
            'joined_date.required' => 'The joined date field is required.',
            'joined_date.before_or_equal' => 'The joined date cannot be in the future.',
        ]);

        $data['member_code'] = Member::nextCode();
        $member = Member::create($data);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$member->name}\" ({$member->member_code}) added");
    }
}
