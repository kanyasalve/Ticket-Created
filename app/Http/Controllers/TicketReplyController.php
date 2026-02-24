<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminReplied;


class TicketReplyController extends Controller
{
    // Store reply
  public function store(Request $request, Ticket $ticket)
{
    $request->validate([
        'message' => 'required|string'
    ]);

    $reply = TicketReply::create([
        'ticket_id' => $ticket->id,
        'user_id' => Auth::id(),
        'message' => $request->message
    ]);

    if(auth()->user()->role == 'admin'){
        Mail::to($ticket->user->email)
            ->send(new AdminReplied($ticket));
    }

    return back()->with('success', 'Reply Sent Successfully');
}
}