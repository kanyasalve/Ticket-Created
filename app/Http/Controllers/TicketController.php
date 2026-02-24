<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketCreated;
use App\Mail\TicketStatusChanged;
class TicketController extends Controller
{
    // List all tickets for logged-in user
    public function index()
{
    // Only logged-in user's tickets
    $tickets = Ticket::with('replies.user')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('user.index', compact('tickets'));
}
    // Show create ticket form
    public function create()
    {
        return view('tickets.create');
    }

   
public function store(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'description' => 'required|string|min:10',
        'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ],[
        'subject.required' => 'Subject is required',
        'subject.max' => 'Subject must not exceed 255 characters',

        'description.required' => 'Description is required',
        'description.min' => 'Description must be at least 10 characters',

        'attachment.mimes' => 'Attachment must be jpg, jpeg, png or pdf',
        'attachment.max' => 'File size must be less than 2MB'
    ]);

    $ticket = new Ticket();
    $ticket->user_id = auth()->id();
    $ticket->subject = $request->subject;
    $ticket->description = $request->description;
    $ticket->status = 'Pending';

    if ($request->hasFile('attachment')) {
        $filePath = $request->file('attachment')->store('attachments', 'public');
        $ticket->attachment = $filePath;
    }

    $ticket->save();

    return redirect()->route('user.tickets')->with('success', 'Ticket Created Successfully');
}

    // Show single ticket + replies
    public function show(Ticket $ticket)
{
    if (auth()->user()->role !== 'admin' && 
        $ticket->user_id !== auth()->id()) {
        abort(403);
    }

    return view('tickets.show', compact('ticket'));
}


    // Admin - View All Tickets
public function adminIndex(Request $request)
{
    $query = Ticket::with('user');

    if($request->status){
        $query->where('status', $request->status);
    }

    $tickets = $query->latest()->get();

    // ✅ STATUS COUNTS
    $pendingCount = Ticket::where('status','Pending')->count();
    $inProgressCount = Ticket::where('status','In-Progress')->count();
    $resolvedCount = Ticket::where('status','Resolved')->count();

    return view('admin.tickets.index', compact(
        'tickets',
        'pendingCount',
        'inProgressCount',
        'resolvedCount'
    ));
}

public function updateStatus(Request $request, Ticket $ticket)
{
    if(auth()->user()->role !== 'admin'){
        abort(403);
    }

    $request->validate([
        'status' => 'required|in:Pending,In-Progress,Resolved'
    ]);

    $ticket->update([
        'status' => $request->status
    ]);

    // ✅ EMAIL SEND HERE
    Mail::to($ticket->user->email)
        ->send(new TicketStatusChanged($ticket));

    return back()->with('success','Status Updated Successfully');
}

public function changeStatus(Request $request, $id)
{
    $ticket = Ticket::findOrFail($id);

    $request->validate([
        'status' => 'required'
    ]);

    $ticket->status = $request->status;
    $ticket->save();

    return back()->with('success','Status Updated Successfully');
}
}