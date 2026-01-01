<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Get user statistics
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::whereNotNull('email_verified_at')->count(),
            'new_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'new_users_this_month' => User::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'total_views' => 0, // Add your view count logic here
            'total_posts' => 0, // Add your posts count logic here,
            'user_activity' => [
                'today' => User::whereNotNull('last_login_at')
                    ->whereDate('last_login_at', today())
                    ->count(),
                'this_week' => User::whereNotNull('last_login_at')
                    ->whereBetween('last_login_at', [now()->startOfWeek(), now()])
                    ->count(),
                'this_month' => User::whereNotNull('last_login_at')
                    ->whereYear('last_login_at', now()->year)
                    ->whereMonth('last_login_at', now()->month)
                    ->count(),
            ],
            'recent_users' => User::orderBy('created_at', 'desc')->take(5)->get(),
            'user_registrations' => $this->getUserRegistrationsData()
        ];

        // Sample recent activities data
        $recentActivities = [
            [
                'user_avatar' => asset('public/images/faces/face1.jpg'),
                'user_name' => 'John Doe',
                'title' => 'New user registered',
                'description' => 'John Doe created a new account',
                'time_ago' => '2 minutes ago',
                'type_color' => 'success',
                'icon' => 'user-add'
            ],
            [
                'user_avatar' => asset('public/images/faces/face2.jpg'),
                'user_name' => 'Jane Smith',
                'title' => 'Profile updated',
                'description' => 'Jane Smith updated her profile picture',
                'time_ago' => '1 hour ago',
                'type_color' => 'info',
                'icon' => 'camera'
            ],
            [
                'user_avatar' => asset('public/images/faces/face3.jpg'),
                'user_name' => 'Admin',
                'title' => 'System update',
                'description' => 'System maintenance completed',
                'time_ago' => '3 hours ago',
                'type_color' => 'warning',
                'icon' => 'info-large'
            ]
        ];

        // Get all users for the dashboard
        $users = User::latest()->paginate(10);

        return view('admin.dashboard', compact('stats', 'recentActivities', 'users'));
    }

    /**
     * Get user registration data for the last 30 days
     *
     * @return array
     */
    private function getUserRegistrationsData()
    {
        $data = [];
        $endDate = now();
        $startDate = now()->subDays(29);

        $results = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('date')
        ->pluck('count', 'date')
        ->toArray();

        // Fill in all dates in the range, even if there are no registrations
        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $date = $currentDate->format('Y-m-d');
            $data[$date] = $results[$date] ?? 0;
            $currentDate->addDay();
        }

        return $data;
    }
}
