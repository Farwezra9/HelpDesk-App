<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'categories_id',
        'department_id',
        'assigned_to',
        'title',
        'description',
        'priority',
        'status',
        'sla_deadline',
        'resolved_at',
        'attachment',
    ];

    protected $casts = [
        'sla_deadline' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    // 🔹 Pelapor
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Agent yang menangani
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // 🔹 Department tujuan
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // 🔹 Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 🔹 Komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}