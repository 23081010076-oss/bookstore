@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-envelope"></i> Contact Messages</h2>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr class="{{ $contact->status === 'new' ? 'table-warning' : '' }}">
                        <td><strong>#{{ $contact->id }}</strong></td>
                        <td>
                            <div>{{ $contact->name }}</div>
                            @if($contact->user)
                                <small class="text-muted">
                                    <i class="bi bi-person-check"></i> Registered User
                                </small>
                            @else
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> Guest
                                </small>
                            @endif
                        </td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ Str::limit($contact->subject, 30) }}</td>
                        <td>
                            @if($contact->status === 'new')
                                <span class="badge bg-warning">New</span>
                            @elseif($contact->status === 'read')
                                <span class="badge bg-info">Read</span>
                            @else
                                <span class="badge bg-success">Replied</span>
                            @endif
                        </td>
                        <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $contact->id }}">
                                <i class="bi bi-eye"></i> View
                            </button>
                            @if($contact->status !== 'replied')
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#replyModal{{ $contact->id }}">
                                    <i class="bi bi-reply"></i> Reply
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No contact messages found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $contacts->links() }}
        </div>
    </div>
</div>

<!-- View Message Modals -->
@foreach($contacts as $contact)
<div class="modal fade" id="viewModal{{ $contact->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Message Details #{{ $contact->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>From:</strong><br>
                        {{ $contact->name }}<br>
                        <small class="text-muted">{{ $contact->email }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Date:</strong><br>
                        {{ $contact->created_at->format('d F Y, H:i') }}
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Subject:</strong><br>
                    {{ $contact->subject }}
                </div>

                <div class="mb-3">
                    <strong>Message:</strong>
                    <div class="border rounded p-3 bg-light">
                        {{ $contact->message }}
                    </div>
                </div>

                @if($contact->reply)
                    <hr>
                    <div class="mb-3">
                        <strong>Your Reply:</strong>
                        <div class="border rounded p-3 bg-success bg-opacity-10">
                            {{ $contact->reply }}
                        </div>
                        <small class="text-muted">Replied at: {{ $contact->replied_at->format('d M Y, H:i') }}</small>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                @if($contact->status === 'new')
                    <form action="{{ route('admin.contacts.markAsRead', $contact) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-secondary">
                            <i class="bi bi-check"></i> Mark as Read
                        </button>
                    </form>
                @endif
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal{{ $contact->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reply to {{ $contact->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.contacts.reply', $contact) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Original Message:</label>
                        <div class="border rounded p-3 bg-light">
                            <strong>Subject:</strong> {{ $contact->subject }}<br>
                            <strong>Message:</strong><br>
                            {{ $contact->message }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="reply{{ $contact->id }}" class="form-label">Your Reply <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reply{{ $contact->id }}" name="reply" rows="6" 
                                  placeholder="Write your reply here..." required></textarea>
                        <div class="form-text">Minimum 10 characters</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
