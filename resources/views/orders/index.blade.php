@extends('layouts.app')

@section('title', 'My Orders - BookStore')

@section('content')
<h1 class="mb-4">My Orders</h1>

@if($orders->count() > 0)
    @foreach($orders as $order)
        <div class="card mb-3">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <strong>Order #{{ $order->id }}</strong><br>
                        <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                    </div>
                    <div class="col-md-4 text-center">
                        <small class="text-muted d-block">Status Pembayaran</small>
                        <span class="badge 
                            @if($order->payment_status == 'unpaid') bg-danger
                            @elseif($order->payment_status == 'paid') bg-warning
                            @else bg-success
                            @endif">
                            @if($order->payment_status == 'unpaid') Belum Bayar
                            @elseif($order->payment_status == 'paid') Menunggu Verifikasi
                            @else Pembayaran Terverifikasi
                            @endif
                        </span>
                    </div>
                    <div class="col-md-4 text-end">
                        <small class="text-muted d-block">Status Pesanan</small>
                        <span class="badge 
                            @if($order->status == 'pending') bg-secondary
                            @elseif($order->status == 'processing') bg-info
                            @elseif($order->status == 'completed') bg-success
                            @else bg-danger
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($order->payment_status == 'unpaid')
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Pembayaran diperlukan!</strong> 
                        Silakan upload bukti pembayaran agar pesanan dapat diproses.
                        <a href="{{ route('payment.show', $order) }}" class="btn btn-sm btn-primary ms-2">
                            <i class="bi bi-upload"></i> Upload Bukti
                        </a>
                    </div>
                @elseif($order->payment_status == 'paid')
                    <div class="alert alert-info">
                        <i class="bi bi-clock-history"></i>
                        Bukti pembayaran sedang diverifikasi oleh admin.
                    </div>
                @endif

                <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
                
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->book->title }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
@else
    <div class="alert alert-info">
        <i class="bi bi-inbox"></i> You haven't placed any orders yet. <a href="{{ route('home') }}">Start shopping</a>
    </div>
@endif
@endsection
