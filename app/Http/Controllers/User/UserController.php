<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        return Inertia::render('User/Dashboard', [
            'stats' => [
                'total_my_tickets' => Ticket::where('user_id', $user->id)->count(),
                'pending_tickets' => Ticket::where('user_id', $user->id)->where('status', 'open')->count(),
                'resolved_tickets' => Ticket::where('user_id', $user->id)->where('status', 'resolved')->count(),
            ],
            'recent_tickets' => Ticket::where('user_id', $user->id)
                ->with('category')
                ->latest()
                ->take(5)
                ->get()
        ]);
    }
}