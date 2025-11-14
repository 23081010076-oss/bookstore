@extends('layouts.app')

@section('title', 'Home - BookStore')

@section('content')
<div class="jumbotron bg-light p-5 rounded mb-4">
    <h1 class="display-4">Welcome to BookStore!</h1>
    <p class="lead">Find your favorite books and enjoy reading</p>
    @guest
        <hr class="my-4">
        <p><i class="bi bi-info-circle"></i> <strong>Please login to purchase books and contact admin</strong></p>
        <a class="btn btn-primary btn-lg" href="{{ route('login') }}" role="button">
            <i class="bi bi-box-arrow-in-right"></i> Login Now
        </a>
        <a class="btn btn-outline-primary btn-lg" href="{{ route('register') }}" role="button">
            <i class="bi bi-person-plus"></i> Register
        </a>
    @endguest
</div>

<!-- Search & Filter Section -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('home') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Search by title, author, description..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="category">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="sort" id="sortSelect">
                    <option value="latest" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title: A-Z</option>
                    <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title: Z-A</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'category', 'sort']))
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results Info -->
@if(request()->hasAny(['search', 'category', 'sort']))
    <div class="alert alert-info d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-funnel-fill"></i> <strong>Active Filters:</strong>
            @if(request('search'))
                <span class="badge bg-primary">Search: "{{ request('search') }}"</span>
            @endif
            @if(request('category'))
                <span class="badge bg-success">Category: {{ $categories->find(request('category'))->name ?? 'All' }}</span>
            @endif
            @if(request('sort') && request('sort') != 'latest')
                <span class="badge bg-info">
                    Sort: {{ ucwords(str_replace('_', ' ', request('sort'))) }}
                </span>
            @endif
            <span class="ms-2">- Found <strong>{{ $books->total() }}</strong> book(s)</span>
        </div>
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-x-circle"></i> Clear All
        </a>
    </div>
@endif

<h2 class="mb-4">
    @if(request('search'))
        Search Results
    @else
        Latest Books
    @endif
</h2>

<div class="row">
    @forelse($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 250px; object-fit: cover;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                        <div class="text-center text-white">
                            <i class="bi bi-book" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-0">No Image</p>
                        </div>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title" title="{{ $book->title }}" style="height: 3rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $book->title }}</h5>
                    <p class="card-text text-muted small mb-1">{{ $book->author }}</p>
                    <p class="card-text mb-2"><span class="badge bg-secondary">{{ $book->category->name }}</span></p>
                    <p class="card-text fw-bold text-primary fs-5 mb-1">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                    <p class="card-text small text-muted mb-3">Stock: {{ $book->stock }}</p>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-primary btn-sm mt-auto w-100">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="bi bi-search" style="font-size: 3rem;"></i>
                <h4 class="mt-3">No Books Found</h4>
                @if(request()->hasAny(['search', 'category']))
                    <p>No books match your search criteria. Try different keywords or filters.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise"></i> View All Books
                    </a>
                @else
                    <p>There are no books available at the moment.</p>
                @endif
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $books->links() }}
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-focus search input on page load if search is active
        @if(request('search'))
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.focus();
                searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
            }
        @endif
        
        // Auto-submit form when category or sort changes (better UX)
        const categorySelect = document.querySelector('select[name="category"]');
        const sortSelect = document.getElementById('sortSelect');
        const filterForm = document.querySelector('form[action="{{ route('home') }}"]');
        
        if (categorySelect && filterForm) {
            categorySelect.addEventListener('change', function() {
                filterForm.submit();
            });
        }
        
        if (sortSelect && filterForm) {
            sortSelect.addEventListener('change', function() {
                filterForm.submit();
            });
        }
        
        // Keyboard shortcut: Press '/' to focus search
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && !e.ctrlKey && !e.metaKey && !e.altKey) {
                const searchInput = document.querySelector('input[name="search"]');
                const activeElement = document.activeElement;
                
                // Only trigger if not already in an input/textarea
                if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
