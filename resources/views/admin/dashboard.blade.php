@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Users</h5>
                        <h2 class="mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <i class="bi bi-people fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Books</h5>
                        <h2 class="mb-0">{{ $totalBooks }}</h2>
                    </div>
                    <i class="bi bi-book fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Categories</h5>
                        <h2 class="mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <i class="bi bi-tags fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Orders</h5>
                        <h2 class="mb-0">{{ $totalOrders }}</h2>
                    </div>
                    <i class="bi bi-cart fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle"></i> Add Category
                </a>
                <a href="{{ route('admin.books.create') }}" class="btn btn-success me-2">
                    <i class="bi bi-plus-circle"></i> Add Book
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-info">
                    <i class="bi bi-people"></i> View Users
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
