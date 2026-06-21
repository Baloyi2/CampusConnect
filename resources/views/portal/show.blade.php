@extends('layouts.app')

@section('content')
    @php($module = $modules[$record->module] ?? ['name' => ucfirst($record->module), 'accent' => '#334155'])
    <div class="topbar detail">
        <div>
            <h1>{{ $record->title }}</h1>
            <p class="subtitle">{{ $module['name'] }} / {{ $record->category }}</p>
        </div>
        <a class="button secondary" href="{{ route('portal.index', ['module' => $record->module]) }}">Back</a>
    </div>

    <article class="card detail" style="border-top:4px solid {{ $module['accent'] }}">
        <p class="description">{{ $record->description }}</p>
        <div>
            <div class="kv"><strong>Status</strong><span>{{ ucfirst($record->status) }}</span></div>
            <div class="kv"><strong>User</strong><span>{{ $record->user ? $record->user->name . ' (' . ucfirst($record->user->role) . ')' : 'Unassigned' }}</span></div>
            <div class="kv"><strong>Location</strong><span>{{ $record->location ?: 'Not specified' }}</span></div>
            <div class="kv"><strong>Contact</strong><span>{{ trim(($record->contact_name ?: '') . ' ' . ($record->contact_email ?: '')) ?: 'Not specified' }}</span></div>
            <div class="kv"><strong>Time</strong><span>{{ $record->starts_at ? $record->starts_at->format('d M Y H:i') : 'Not scheduled' }}{{ $record->ends_at ? ' to ' . $record->ends_at->format('d M Y H:i') : '' }}</span></div>
            <div class="kv"><strong>Price</strong><span>{{ $record->price ? 'R ' . number_format((float) $record->price, 2) : 'Not applicable' }}</span></div>
            <div class="kv"><strong>Capacity</strong><span>{{ $record->capacity ?? 'Not applicable' }}</span></div>
            @foreach (($record->metadata ?? []) as $key => $value)
                <div class="kv"><strong>{{ $key }}</strong><span>{{ $value }}</span></div>
            @endforeach
        </div>
        <form method="POST" action="{{ route('portal.status', $record) }}" class="filters">
            @csrf
            @method('PATCH')
            <select name="status">
                @foreach (['open', 'pending', 'verified', 'reserved', 'approved', 'closed'] as $status)
                    <option value="{{ $status }}" @selected($record->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="button" type="submit">Update Status</button>
        </form>
    </article>
@endsection
