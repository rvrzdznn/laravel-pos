
@extends('layouts.app')

@section('title', 'Staff Management')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 28px;">
        <div>
            <h1 style="font-size: 28px; color: #26362f; margin: 0 0 6px;">
                Staff Management
            </h1>
            <p style="font-size: 14px; color: #849087; margin: 0;">
                Manage your Brew & Co. team accounts.
            </p>
        </div>

        <a href="{{ route('users.create') }}"
           style="background: #263a30; color: white; padding: 12px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;">
            + Add Staff Member
        </a>
    </div>

    @if (session('success'))
        <div style="background: #eaf4ec; color: #34734a; padding: 14px 18px; border-radius: 9px; margin-bottom: 20px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; gap: 14px; margin-bottom: 22px; flex-wrap: wrap;">
        <div style="background: white; border: 1px solid #e9ebe6; border-radius: 12px; padding: 18px 22px; min-width: 180px;">
            <p style="font-size: 12px; color: #849087; margin: 0 0 8px;">Total Staff Accounts</p>
            <h2 style="font-size: 26px; color: #26362f; margin: 0;">{{ $users->count() }}</h2>
        </div>
    </div>

    <div style="background: white; border: 1px solid #e9ebe6; border-radius: 14px; overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #edf0eb;">
            <h2 style="font-size: 16px; color: #26362f; margin: 0;">Team Accounts</h2>
            <p style="font-size: 12px; color: #849087; margin: 5px 0 0;">
                Staff members registered in the system.
            </p>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #fafbf9; color: #849087; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                        <th style="padding: 15px 24px;">ID</th>
                        <th style="padding: 15px 24px;">Staff Member</th>
                        <th style="padding: 15px 24px;">Username</th>
                        <th style="padding: 15px 24px;">Full Name</th>
                        <th style="padding: 15px 24px;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr style="border-top: 1px solid #edf0eb; color: #35443b; font-size: 13px;">
                            <td style="padding: 15px 24px; color: #849087;">
                                #{{ $user->id }}
                            </td>

                            <td style="padding: 12px 24px;">
                                <img
                                    src="{{ $user->avatar
                                        ? asset('storage/' . $user->avatar)
                                        : asset('images/avatar-placeholder.png') }}"
                                    alt="{{ $user->full_name }} Avatar"
                                    width="42"
                                    height="42"
                                    style="object-fit: cover; border-radius: 50%; border: 2px solid #edf0eb;"
                                >
                            </td>

                            <td style="padding: 15px 24px; font-weight: 600;">
                                {{ $user->username }}
                            </td>

                            <td style="padding: 15px 24px;">
                                {{ $user->full_name }}
                            </td>

                            <td style="padding: 15px 24px;">
                                <a
                                    href="{{ route('users.edit', $user->id) }}"
                                    style="color: #526e5c; font-weight: 700; text-decoration: none;"
                                >
                                    Edit →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 35px; text-align: center; color: #849087;">
                                No staff accounts found. Add your first staff member to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
