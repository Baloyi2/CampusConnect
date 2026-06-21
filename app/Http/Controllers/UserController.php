<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public const ROLES = [
        'student' => 'Students',
        'staff' => 'Staff',
        'security' => 'Campus Security',
        'landlord' => 'Landlords',
        'alumni' => 'Alumni',
        'admin' => 'Administrators',
    ];

    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('portalRecords')
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')->toString()))
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . $request->string('search')->toString() . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('student_number', 'like', $term)
                        ->orWhere('faculty', 'like', $term);
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => self::ROLES,
            'selectedModule' => '',
            'modules' => PortalController::MODULES,
            'stats' => [],
        ]);
    }
}
