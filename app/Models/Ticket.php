<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject',
        'description',
        'attachment',
        'status',
    ];

    // Relation: Ticket belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation: Ticket has many replies
    public function replies()
    {
        return $this->hasMany(TicketReply::class);
    }
}