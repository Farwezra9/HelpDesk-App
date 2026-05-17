<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
   public function index() {
    return Inertia::render('User/Tickets/Index', [
        'tickets' => auth()->user()->tickets()->with('category')->latest()->get()
    ]);
}
    public function show(Ticket $ticket)
{
    if ($ticket->user_id !== auth()->id()) abort(403);
    
    return Inertia::render('User/Tickets/Show', [
        'ticket' => $ticket->load(['category', 'comments.user'])
    ]);
}

    public function create()
    {
        return Inertia::render('User/Tickets/Create', [
            'category' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:category,id',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);

        Ticket::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open',
        ]);

        return redirect()->route('user.tickets.index')->with('message', 'Laporan berhasil dikirim!');
    }
}