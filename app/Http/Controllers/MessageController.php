<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class MessageController extends Controller
{
    /**
     * Show the messages dashboard
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // In a real app, you would fetch actual conversations from your database
        // This is a placeholder for demonstration
        $conversations = [
            [
                'id' => 1,
                'user' => [
                    'id' => 2,
                    'name' => 'Alex Johnson',
                    'image' => 'https://randomuser.me/api/portraits/women/44.jpg',
                    'is_online' => true
                ],
                'last_message' => 'Hey there! How are you doing?',
                'unread_count' => 2,
                'time_ago' => '2h ago'
            ],
            [
                'id' => 2,
                'user' => [
                    'id' => 3,
                    'name' => 'Jordan Smith',
                    'image' => 'https://randomuser.me/api/portraits/men/32.jpg',
                    'is_online' => false
                ],
                'last_message' => 'Looking forward to our date!',
                'unread_count' => 0,
                'time_ago' => '1d ago'
            ],
            [
                'id' => 3,
                'user' => [
                    'id' => 4,
                    'name' => 'Taylor Wilson',
                    'image' => 'https://randomuser.me/api/portraits/women/68.jpg',
                    'is_online' => true
                ],
                'last_message' => 'What are your plans for the weekend?',
                'unread_count' => 5,
                'time_ago' => '3h ago'
            ]
        ];

        $activeChat = 1; // Default to first conversation
        
        return view('messages.index', [
            'conversations' => $conversations,
            'activeChat' => $activeChat
        ]);
    }
}
