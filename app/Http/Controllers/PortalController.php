<?php

namespace App\Http\Controllers;

use App\Models\PortalRecord;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public const MODULES = [
        'lost-found' => ['name' => 'Lost and Found', 'icon' => 'search', 'accent' => '#0f766e'],
        'marketplace' => ['name' => 'Student Marketplace', 'icon' => 'store', 'accent' => '#b45309'],
        'navigation' => ['name' => 'Campus Navigation', 'icon' => 'map', 'accent' => '#2563eb'],
        'safety' => ['name' => 'Emergency Safety', 'icon' => 'shield', 'accent' => '#dc2626'],
        'events' => ['name' => 'Student Events', 'icon' => 'calendar', 'accent' => '#7c3aed'],
        'accommodation' => ['name' => 'Accommodation Finder', 'icon' => 'home', 'accent' => '#16a34a'],
        'forum' => ['name' => 'Discussion Forum', 'icon' => 'messages', 'accent' => '#0891b2'],
        'resources' => ['name' => 'Academic Resources', 'icon' => 'book', 'accent' => '#4f46e5'],
        'study-groups' => ['name' => 'Study Groups', 'icon' => 'users', 'accent' => '#c026d3'],
        'scholarships' => ['name' => 'Scholarships and Bursaries', 'icon' => 'award', 'accent' => '#ca8a04'],
        'jobs' => ['name' => 'Part-Time Jobs', 'icon' => 'briefcase', 'accent' => '#475569'],
        'library' => ['name' => 'Library', 'icon' => 'library', 'accent' => '#0369a1'],
        'networking' => ['name' => 'Networking', 'icon' => 'network', 'accent' => '#db2777'],
        'news' => ['name' => 'Campus News', 'icon' => 'newspaper', 'accent' => '#65a30d'],
        'productivity' => ['name' => 'Productivity', 'icon' => 'check', 'accent' => '#0d9488'],
        'analytics' => ['name' => 'Analytics', 'icon' => 'chart', 'accent' => '#9333ea'],
        'social' => ['name' => 'Social Feed', 'icon' => 'heart', 'accent' => '#e11d48'],
        'ai' => ['name' => 'AI Assistant Hub', 'icon' => 'sparkles', 'accent' => '#6d28d9'],
        'cloud' => ['name' => 'Cloud Files', 'icon' => 'cloud', 'accent' => '#0284c7'],
        'security' => ['name' => 'Security Center', 'icon' => 'lock', 'accent' => '#334155'],
    ];

    public function index(Request $request): View
    {
        $records = PortalRecord::query()
            ->with('user')
            ->when($request->filled('module'), fn ($query) => $query->where('module', $request->string('module')->toString()))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . $request->string('search') . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhere('category', 'like', $term);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = PortalRecord::selectRaw('module, count(*) as total')
            ->groupBy('module')
            ->pluck('total', 'module');

        return view('portal.index', [
            'modules' => self::MODULES,
            'records' => $records,
            'stats' => $stats,
            'selectedModule' => $request->string('module')->toString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('portal.create', [
            'modules' => self::MODULES,
            'selectedModule' => $request->string('module')->toString(),
            'users' => User::orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'module' => ['required', 'string', 'max:60'],
            'user_id' => ['nullable', 'exists:users,id'],
            'category' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:3000'],
            'status' => ['required', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:160'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'metadata_text' => ['nullable', 'string', 'max:1200'],
        ]);

        $validated['metadata'] = $this->metadataFromText($validated['metadata_text'] ?? null);
        unset($validated['metadata_text']);

        PortalRecord::create($validated);

        return redirect()->route('portal.index', ['module' => $validated['module']])
            ->with('status', 'CampusConnect record created.');
    }

    public function show(PortalRecord $record): View
    {
        return view('portal.show', [
            'modules' => self::MODULES,
            'record' => $record->load('user'),
        ]);
    }

    public function updateStatus(Request $request, PortalRecord $record): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'max:40'],
        ]);

        $record->update($validated);

        return back()->with('status', 'Status updated.');
    }

    private function metadataFromText(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->filter()
            ->mapWithKeys(function (string $line): array {
                [$key, $value] = array_pad(explode(':', $line, 2), 2, '');

                return [trim($key) => trim($value)];
            })
            ->filter(fn ($value, $key) => $key !== '' && $value !== '')
            ->all();
    }
}
