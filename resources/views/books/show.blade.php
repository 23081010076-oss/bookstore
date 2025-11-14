@extends('layouts.app')

@section('title', $book->title . ' - BookStore')

@section('content')
<div class="row">
    <div class="col-md-4">
        @if($book->image)
            <img src="{{ asset('storage/' . $book->image) }}" class="img-fluid rounded" alt="{{ $book->title }}">
        @else
            <img src="https://via.placeholder.com/400x600?text=No+Image" class="img-fluid rounded" alt="{{ $book->title }}">
        @endif
    </div>
    <div class="col-md-8">
        <h1>{{ $book->title }}</h1>
        <h4 class="text-muted">By {{ $book->author }}</h4>
        <p><span class="badge bg-secondary">{{ $book->category->name }}</span></p>
        
        <h3 class="text-primary fw-bold">Rp {{ number_format($book->price, 0, ',', '.') }}</h3>
        
        <p class="mt-3"><strong>Stock:</strong> {{ $book->stock }} available</p>
        
        <div class="mt-3">
            <h5>Description:</h5>
            <p>{{ $book->description ?? 'No description available' }}</p>
        </div>
        
        @auth
            @if(!auth()->user()->isAdmin() && $book->stock > 0)
                <form action="{{ route('cart.add', $book) }}" method="POST" class="mt-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <label for="quantity" class="form-label">Quantity:</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $book->stock }}" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </form>
            @elseif($book->stock == 0)
                <div class="alert alert-warning mt-4">
                    <i class="bi bi-exclamation-triangle"></i> This book is currently out of stock
                </div>
            @endif
        @else
            <div class="alert alert-warning mt-4">
                <i class="bi bi-lock"></i> <strong>Login Required!</strong> 
                <p class="mb-2">Please login to purchase this book.</p>
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
                <span class="mx-2">or</span>
                <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-person-plus"></i> Register
                </a>
            </div>
        @endauth
    </div>
</div>

<!-- Related Books Section -->
@if($relatedBooks->count() > 0)
<div class="mt-5">
    <h3 class="mb-4">Related Books in {{ $book->category->name }}</h3>
    <div class="row">
        @foreach($relatedBooks as $relatedBook)
        <div class="col-md-3 mb-3">
            <div class="card h-100 shadow-sm">
                @if($relatedBook->image)
                    <img src="{{ asset('storage/' . $relatedBook->image) }}" class="card-img-top" alt="{{ $relatedBook->title }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <div class="text-center text-white">
                            <i class="bi bi-book" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title" style="height: 2.5rem; overflow: hidden;">{{ Str::limit($relatedBook->title, 40) }}</h6>
                    <p class="card-text text-muted small">{{ $relatedBook->author }}</p>
                    <p class="card-text fw-bold text-primary">Rp {{ number_format($relatedBook->price, 0, ',', '.') }}</p>
                    <a href="{{ route('books.show', $relatedBook) }}" class="btn btn-sm btn-outline-primary mt-auto">
                        <i class="bi bi-eye"></i> View
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
