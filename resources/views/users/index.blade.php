@extends('layouts.app')

@section('content')
    <div class="topbar">
        <div>
            <h1>System Users</h1>
            <p class="subtitle">CampusConnect supports students, staff, security, landlords, alumni, and administrators.</p>
        </div>
        <a class="button secondary" href="{{ route('portal.index') }}">Portal</a>
    </div>

    <form class="filters" method="GET" action="{{ route('users.index') }}">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email, student number, faculty">
        <select name="role">
            <option value="">All roles</option>
            @foreach ($roles as $key => $label)
                <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="button secondary" type="submit">Search</button>
    </form>

    <section class="grid">
        @foreach ($users as $user)
            <article class="card">
                <div class="meta">
                    <span class="pill">{{ ucfirst($user->role) }}</span>
                    <span class="pill">{{ ucfirst($user->status) }}</span>
                    <span>{{ $user->portal_records_count }} records</span>
                </div>
                <h2>{{ $user->name }}</h2>
                <p class="description">{{ $user->bio ?: 'CampusConnect user account.' }}</p>
                <div class="meta">
                    <span>{{ $user->email }}</span>
                    @if ($user->student_number)<span>{{ $user->student_number }}</span>@endif
                    @if ($user->faculty)<span>{{ $user->faculty }}</span>@endif
                    @if ($user->year_of_study)<span>Year {{ $user->year_of_study }}</span>@endif
                </div>
            </article>
        @endforeach
    </section>

    <div class="pagination">{{ $users->links() }}</div>
@endsection
