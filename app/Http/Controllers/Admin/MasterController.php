<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ticket;
use Inertia\Inertia;

class MasterController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_tickets' => Ticket::count(),
                'open_tickets'    => Ticket::where('status', 'open')->count(),
                'pending_tickets' => Ticket::where('status', 'pending')->count(),
                'resolved_tickets'=> Ticket::where('status', 'resolved')->count(),
                'total_users'     => User::where('role', 'user')->count(),
            ]
        ]);
    }
}