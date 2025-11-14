@extends('layouts.app')

@section('title', 'Contact Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @guest
                <!-- Login Required Message -->
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="bi bi-lock"></i> Login Required</h4>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="bi bi-envelope-x" style="font-size: 4rem; color: #ffc107;"></i>
                        <h3 class="mt-3">Please Login to Contact Admin</h3>
                        <p class="text-muted mb-4">
                            You need to login to your account to send a message to the admin.
                        </p>
                        <div class="d-grid gap-2 col-md-6 mx-auto">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-person-plus"></i> Register New Account
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            @else
            <!-- Previous Messages & Replies -->
            @if($messages->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-chat-dots"></i> Your Messages & Replies</h5>
                </div>
                <div class="card-body">
                    @foreach($messages as $msg)
                        <div class="mb-4 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">{{ $msg->subject }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> {{ $msg->created_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                                <span class="badge 
                                    @if($msg->status == 'replied') bg-success
                                    @elseif($msg->status == 'read') bg-info
                                    @else bg-warning
                                    @endif">
                                    {{ ucfirst($msg->status) }}
                                </span>
                            </div>
                            
                            <div class="ps-3 border-start border-3 border-primary">
                                <p class="mb-0"><strong>Your Message:</strong></p>
                                <p class="text-muted">{{ $msg->message }}</p>
                            </div>

                            @if($msg->reply)
                                <div class="ps-3 border-start border-3 border-success mt-3">
                                    <p class="mb-0"><strong><i class="bi bi-reply-fill text-success"></i> Admin Reply:</strong></p>
                                    <p class="text-muted mb-1">{{ $msg->reply }}</p>
                                    <small class="text-muted">
                                        <i class="bi bi-clock"></i> Replied at: {{ $msg->replied_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                            @else
                                <div class="alert alert-light mt-2 mb-0">
                                    <i class="bi bi-hourglass-split"></i> Waiting for admin response...
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- New Message Form -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-envelope"></i> Send New Message</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <p class="text-muted mb-4">
                        Have a question or feedback? Send us a message and we'll get back to you as soon as possible.
                    </p>

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject') }}" 
                                   placeholder="e.g., Question about order, Feedback, etc." required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="6" 
                                      placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Minimum 10 characters</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Home
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="card shadow mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Other Ways to Reach Us</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-envelope-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted">Email</small>
                                    <div>admin@bookstore.com</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted">Phone</small>
                                    <div>+62 123 4567 890</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted">Working Hours</small>
                                    <div>Mon-Fri, 9AM-5PM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endguest
        </div>
    </div>
</div>
@endsection
