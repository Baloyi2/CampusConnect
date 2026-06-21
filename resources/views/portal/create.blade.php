@extends('layouts.app')

@section('content')
    <div class="topbar">
        <div>
            <h1>Create CampusConnect Record</h1>
            <p class="subtitle">Use one form for lost items, marketplace posts, events, rooms, resources, jobs, alerts, and more.</p>
        </div>
        <a class="button secondary" href="{{ route('portal.index') }}">Back</a>
    </div>

    @if ($errors->any())
        <div class="errors">
            <strong>Please check the form.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="card" method="POST" action="{{ route('portal.store') }}">
        @csrf
        <div class="form-grid">
            <label>Module
                <select name="module" required>
                    @foreach ($modules as $key => $module)
                        <option value="{{ $key }}" @selected(old('module', $selectedModule) === $key)>{{ $module['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select name="status" required>
                    @foreach (['open', 'pending', 'verified', 'reserved', 'approved', 'closed'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'open') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <label>User
                <select name="user_id">
                    <option value="">Unassigned system record</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>{{ $user->name }} - {{ ucfirst($user->role) }}</option>
                    @endforeach
                </select>
            </label>
            <label>Category
                <input name="category" value="{{ old('category') }}" required placeholder="Textbooks, SOS, Bursary, Lecture venue">
            </label>
            <label>Title
                <input name="title" value="{{ old('title') }}" required placeholder="Short record title">
            </label>
            <label class="span-2">Description
                <textarea name="description" required placeholder="Add useful details, claim checks, requirements, or next steps">{{ old('description') }}</textarea>
            </label>
            <label>Location
                <input name="location" value="{{ old('location') }}" placeholder="Building, room, residence, or online">
            </label>
            <label>Price
                <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" placeholder="Optional">
            </label>
            <label>Starts At
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}">
            </label>
            <label>Ends At
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}">
            </label>
            <label>Capacity
                <input type="number" min="0" name="capacity" value="{{ old('capacity') }}" placeholder="Optional">
            </label>
            <label>Contact Name
                <input name="contact_name" value="{{ old('contact_name') }}" placeholder="Person or office">
            </label>
            <label class="span-2">Contact Email
                <input type="email" name="contact_email" value="{{ old('contact_email') }}" placeholder="name@example.com">
            </label>
            <label class="span-2">Extra Fields
                <textarea name="metadata_text" placeholder="One key:value per line, for example ISBN:9780000000000">{{ old('metadata_text') }}</textarea>
            </label>
        </div>
        <button class="button" type="submit">Save Record</button>
    </form>
@endsection
