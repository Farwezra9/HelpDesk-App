<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
            'ticket_id' => 'required|exists:tickets,id'
        ]);

        Comment::create([
            'ticket_id' => $request->ticket_id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        Ticket::where('id', $request->ticket_id)
            ->update(['status' => 'pending']);

        return back();
    }
}