<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message'
    ];

    // Relasi: Komentar ini ada di tiket mana?
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    // Relasi: Siapa yang menulis komentar ini?
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}