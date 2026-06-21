@extends('layouts.app')

@section('content')
    <div class="topbar">
        <div>
            <h1>{{ $selectedModule ? $modules[$selectedModule]['name'] : 'CampusConnect Portal' }}</h1>
            <p class="subtitle">Search, report, list, track, and manage student community services from one dashboard.</p>
        </div>
        <a class="button" href="{{ route('portal.create', ['module' => $selectedModule]) }}">Create Record</a>
    </div>

    <form class="filters" method="GET" action="{{ route('portal.index') }}">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search items, venues, events, resources, jobs">
        <select name="module">
            <option value="">All modules</option>
            @foreach ($modules as $key => $module)
                <option value="{{ $key }}" @selected(request('module') === $key)>{{ $module['name'] }}</option>
            @endforeach
        </select>
        <button class="button secondary" type="submit">Search</button>
    </form>

    <section class="grid">
        @forelse ($records as $record)
            @php($module = $modules[$record->module] ?? ['name' => ucfirst($record->module), 'accent' => '#334155'])
            <article class="card" style="border-top:4px solid {{ $module['accent'] }}">
                <div class="meta">
                    <span class="pill">{{ $module['name'] }}</span>
                    <span class="pill">{{ ucfirst($record->status) }}</span>
                    <span>{{ $record->category }}</span>
                </div>
                <h2><a href="{{ route('portal.show', $record) }}">{{ $record->title }}</a></h2>
                <p class="description">{{ Str::limit($record->description, 150) }}</p>
                <div class="meta">
                    @if ($record->location)<span>{{ $record->location }}</span>@endif
                    @if ($record->user)<span>{{ $record->user->name }}</span>@endif
                    @if ($record->price)<span>R {{ number_format((float) $record->price, 2) }}</span>@endif
                    @if ($record->starts_at)<span>{{ $record->starts_at->format('d M Y H:i') }}</span>@endif
                </div>
            </article>
        @empty
            <article class="card">
                <h2>No records found</h2>
                <p class="description">Create the first record for this module and it will appear here.</p>
            </article>
        @endforelse
    </section>

    <div class="pagination">{{ $records->links() }}</div>
@endsection
