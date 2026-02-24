@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Welcome To Admin Dashboard</h3>

      
    </div>
<!-- STATUS TILES -->
<div class="row mb-4">

    <!-- Pending -->
    <div class="col-md-4">
        <div class="card text-white bg-warning shadow">
            <div class="card-body text-center">
                <h5>Pending</h5>
                <h3>{{ $pendingCount }}</h3>
            </div>
        </div>
    </div>

    <!-- In Progress -->
    <div class="col-md-4">
        <div class="card text-white bg-primary shadow">
            <div class="card-body text-center">
                <h5>In-Progress</h5>
                <h3>{{ $inProgressCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Resolved -->
    <div class="col-md-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body text-center">
                <h5>Resolved</h5>
                <h3>{{ $resolvedCount }}</h3>
            </div>
        </div>
    </div>

</div>
    <div class="card shadow">
        <div class="card-body">
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created By</th>  <!-- NEW -->
                        <th>Operation</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($tickets as $ticket)
                    <tr>
                            <td>{{ $loop->iteration }}</td>  <!-- Serial Number -->

                        <td>{{ $ticket->subject }}</td>

                        <td>{{ Str::limit($ticket->description,50) }}</td>

                        <td>
                            <span class="badge
                                @if($ticket->status=='Pending') bg-warning
                                @elseif($ticket->status=='In-Progress') bg-primary
                                @else bg-success
                                @endif">
                                {{ $ticket->status }}
                            </span>
                        </td>

                        <!-- ROLE COLUMN -->
                        <td>
                            <span class="badge
                                @if($ticket->user->role == 'admin') bg-danger
                                @else bg-secondary
                                @endif">
                                {{ ucfirst($ticket->user->name) }}
                            </span>
                        </td>

                        <td>

    <!-- Reply Button -->
    <button class="btn btn-sm btn-info"
        data-bs-toggle="modal"
        data-bs-target="#viewTicketModal{{ $ticket->id }}">
        Reply
    </button>

    @if(auth()->user()->role == 'admin')
        <!-- Change Status Button -->
        <button class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#statusModal{{ $ticket->id }}">
            Change Status
        </button>
    @endif

</td>
                    </tr>

                    <!-- View Modal -->
                    <div class="modal fade"
                         id="viewTicketModal{{ $ticket->id }}"
                         tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        {{ $ticket->subject }}
                                    </h5>
                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                    </button>
                                </div>

                                <div class="modal-body">

                                    <p>{{ $ticket->description }}</p>

                                    <p>
                                        <strong>Created By:</strong>
                                        <span class="badge
                                            @if($ticket->user->role == 'admin') bg-danger
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst($ticket->user->role) }}
                                        </span>
                                    </p>

                                    <hr>

                                    <h6>Replies</h6>

                                    @foreach($ticket->replies as $reply)
                                        <div class="border p-2 mb-2 rounded
                                            @if($reply->user->role=='admin') bg-light @endif">

                                            <strong>
                                                {{ ucfirst($reply->user->role) }}
                                            </strong>

                                            <p class="mb-1">
                                                {{ $reply->message }}
                                            </p>

                                            <small class="text-muted">
                                                {{ $reply->created_at->format('d M Y h:i A') }}
                                            </small>
                                        </div>
                                    @endforeach

                                    <hr>

                                    <form method="POST"
                                          action="{{ route('tickets.reply',$ticket->id) }}">
                                        @csrf
                                        <textarea name="message"
                                                  class="form-control mb-2"
                                                  placeholder="Write reply..."
                                                  required></textarea>

                                        <button class="btn btn-success btn-sm">
                                            Send Reply
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>
@if(auth()->user()->role == 'admin')
<div class="modal fade"
     id="statusModal{{ $ticket->id }}"
     tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Change Ticket Status</h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form method="POST"
                  action="{{ route('tickets.updateStatus',$ticket->id) }}">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $ticket->subject }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status"
                                class="form-select"
                                required>

                            <option value="Pending"
                                {{ $ticket->status=='Pending'?'selected':'' }}>
                                Pending
                            </option>

                            <option value="In-Progress"
                                {{ $ticket->status=='In-Progress'?'selected':'' }}>
                                In-Progress
                            </option>

                            <option value="Resolved"
                                {{ $ticket->status=='Resolved'?'selected':'' }}>
                                Resolved
                            </option>

                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">
                        Update Status
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endif


                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No Tickets Found
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection