<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Tab;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('role.tabs');
        $tabs = $user->accessibleTabs();
        $isAdmin = $user->role && $user->role->slug === 'admin';

        // Data for all users
        $data = [
            'user' => $user,
            'tabs' => $tabs,
            'isAdmin' => $isAdmin,
        ];

        // Admin-only stats
        if ($isAdmin) {
            $allUsers = User::with('role')->get();

            $data['totalUsers']    = $allUsers->count();
            $data['activeUsers']   = $allUsers->where('active', true)->count();
            $data['inactiveUsers'] = $allUsers->where('active', false)->count();
            $data['verifiedUsers'] = $allUsers->where('face_verified', true)->count();
            $data['maleCount']     = $allUsers->where('gender', 'male')->count();
            $data['femaleCount']   = $allUsers->where('gender', 'female')->count();
            $data['totalRoles']    = Role::count();
            $data['totalTabs']     = Tab::count();
            $data['recentUsers']   = User::with('role')
                ->latest()
                ->take(8)
                ->get();
            $data['roleBreakdown'] = Role::withCount('users')
                ->orderByDesc('users_count')
                ->get();
        }

        return view('home.dashboard', $data);
    }
}
