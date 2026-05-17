<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status'   => 'nullable|in:open,pending,resolved,closed',
            'priority' => 'nullable|in:low,medium,high',
            'search'   => 'nullable|string|max:255',
            'per_page' => 'nullable|integer|min:5|max:100'
        ]);

        $perPage = $validated['per_page'] ?? 10;

        $tickets = Ticket::with(['user', 'category'])
            ->withCount('comments')
            ->when($validated['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($validated['priority'] ?? null, function ($query, $priority) {
                $query->where('priority', $priority);
            })
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'Ilike', "%{$search}%")
                      ->orWhere('description', 'Ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return Inertia::render('Admin/Tickets/Index', [
            'tickets' => $tickets,
            'filters' => $validated
        ]);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load([
            'user',
            'category',
            'comments.user'
        ]);

        return Inertia::render('Admin/Tickets/Show', [
            'ticket' => $ticket
        ]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,pending,resolved,closed'
        ]);

        if ($ticket->status === $validated['status']) {
            return back()->with('message', 'Status tidak berubah.');
        }

        $ticket->update([
            'status' => $validated['status']
        ]);

        return back()->with('message', 'Status berhasil diperbarui.');
    }
}