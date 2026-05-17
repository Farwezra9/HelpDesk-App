<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    // Relasi ke Users
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relasi ke Category
    public function category()
    {
        return $this->hasMany(Category::class);
    }

    // Relasi ke Tickets
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}