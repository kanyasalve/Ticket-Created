@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>My Tickets</h3>

        <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#createTicketModal">
            + Create Ticket
        </button>
    </div>

    <div class="card shadow">
        <div class="card-body">
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                            <td>{{ $loop->iteration }}</td>  <!-- Serial Number -->

                        <td>{{ $ticket->subject }}</td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($ticket->description, 50) }}
                        </td>

                        <td>
                            <span class="badge
                                @if($ticket->status=='Pending') bg-warning
                                @elseif($ticket->status=='In-Progress') bg-primary
                                @else bg-success
                                @endif">
                                {{ $ticket->status }}
                            </span>
                        </td>

                        
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No Tickets Found
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

<!-- Create Ticket Modal -->
<div class="modal fade" id="createTicketModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Create Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <!-- Subject -->
                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               class="form-control @error('subject') is-invalid @enderror">

                        @error('subject')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Attachment -->
                    <div class="mb-3">
                        <label>Attachment (Optional)</label>
                        <input type="file"
                               name="attachment"
                               class="form-control @error('attachment') is-invalid @enderror">

                        @error('attachment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Create</button>
                </div>
            </form>

        </div>
    </div>
</div>

</div>

@endsection