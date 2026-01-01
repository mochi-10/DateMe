<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatchController extends Controller
{
    /**
     * Show the find your match form
     *
     * @return \Illuminate\View\View
     */
    public function findYourMatch()
    {
        return view('matches.findYourMatch');
    }


    /**
     * Store user's match preferences
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'characters' => 'required|array|min:1',
            'characters.*' => 'string|max:50'
        ]);

        // Get the authenticated user
        $user = auth()->user();

        // In a real application, you would save these preferences to the database
        // For example:
        // $user->preferences()->sync($validated['characters']);
        
        // For now, we'll just store them in the session
        session(['user_preferences' => $validated['characters']]);

        return redirect()->route('matches')
            ->with('success', 'Your preferences have been saved successfully!');
    }

    /**
     * Show user's matches
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $currentUser = auth()->user();
        
        // Get users who are not the current user and are active
        $users = \App\Models\User::where('id', '!=', $currentUser->id)
            ->where('status', 'active')
            ->get()
            ->map(function ($user) use ($currentUser) {
                // Calculate age from date_of_birth if available
                $age = $user->date_of_birth ? now()->diffInYears($user->date_of_birth) : null;
                
                // Create location string from city and country
                $location = [];
                if ($user->city) $location[] = $user->city;
                if ($user->country) $location[] = $user->country;
                
                // Simple compatibility score based on common attributes (can be enhanced)
                $compatibility = rand(70, 98); // Temporary random score
                
                return [
                    'id' => $user->id,
                    'name' => $user->fullname ?? $user->name ?? 'Anonymous',
                    'age' => $age,
                    'location' => !empty($location) ? implode(', ', $location) : 'Location not set',
                    'image' => $user->profile_photo_path ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->fullname ?? $user->name ?? 'U') . '&background=667eea&color=fff',
                    'matched_at' => now()->subDays(rand(1, 30)),
                    'last_message' => null, // This would come from messages table in a real app
                    'compatibility' => $compatibility
                ];
            });
            
        // For demonstration, split users into mutual and suggested matches
        $mutualMatches = $users->take(5)->all();
        $suggestedMatches = $users->skip(5)->take(10)->all();

        return view('matches.index', compact('currentUser', 'mutualMatches', 'suggestedMatches'));
    }
}
