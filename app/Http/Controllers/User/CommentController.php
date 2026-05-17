<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'message'   => 'required|string|min:1'
        ]);

        // 2. Cari tiket berdasarkan ticket_id yang dikirim dari Vue
        $ticket = Ticket::findOrFail($request->ticket_id);

        // 3. Keamanan: Pastikan user yang login adalah pemilik tiket ini
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'Ini bukan tiket kamu.');
        }

        // 4. Simpan komentar melalui relasi
        $ticket->comments()->create([
            'user_id' => auth()->id(),
            'message' => $request->message
        ]);

        // 5. Kembali ke halaman sebelumnya (Detail Tiket)
        return back()->with('message', 'Pesan berhasil dikirim.');
    }
}