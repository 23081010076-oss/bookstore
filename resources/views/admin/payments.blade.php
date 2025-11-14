@extends('layouts.admin')

@section('title', 'Payment Verification - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-credit-card-2-front"></i> Verifikasi Pembayaran</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
            <i class="bi bi-clock-history"></i> Menunggu Verifikasi
            <span class="badge bg-danger">{{ $pendingPayments->count() }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="verified-tab" data-bs-toggle="tab" data-bs-target="#verified" type="button">
            <i class="bi bi-check-circle"></i> Terverifikasi
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- Pending Payments -->
    <div class="tab-pane fade show active" id="pending">
        @if($pendingPayments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Tanggal Upload</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingPayments as $order)
                            <tr>
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>
                                    {{ $order->user->name }}<br>
                                    <small class="text-muted">{{ $order->user->email }}</small>
                                </td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->payment_method == 'bank_transfer')
                                        <i class="bi bi-bank"></i> Transfer Bank
                                    @elseif($order->payment_method == 'e_wallet')
                                        <i class="bi bi-wallet2"></i> E-Wallet
                                    @else
                                        <i class="bi bi-cash"></i> Tunai
                                    @endif
                                </td>
                                <td>{{ $order->payment_date->format('d M Y H:i') }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#proofModal{{ $order->id }}">
                                        <i class="bi bi-image"></i> Lihat
                                    </button>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <form action="{{ route('admin.payment.verify', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success" 
                                                    onclick="return confirm('Verifikasi pembayaran ini?')">
                                                <i class="bi bi-check-lg"></i> Verifikasi
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectModal{{ $order->id }}">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Proof Modal -->
                            <div class="modal fade" id="proofModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Bukti Pembayaran - Order #{{ $order->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <p><strong>User:</strong> {{ $order->user->name }}</p>
                                                    <p><strong>Total:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                                    <p><strong>Metode:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Tanggal Order:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                                                    <p><strong>Tanggal Upload:</strong> {{ $order->payment_date->format('d M Y H:i') }}</p>
                                                    @if($order->payment_notes)
                                                        <p><strong>Catatan:</strong> {{ $order->payment_notes }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="text-center">
                                                <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                                                     alt="Payment Proof" 
                                                     class="img-fluid" 
                                                     style="max-height: 500px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Tolak Pembayaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.payment.reject', $order) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p>Order #{{ $order->id }} - {{ $order->user->name }}</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="rejection_reason" class="form-control" rows="4" required 
                                                              placeholder="Contoh: Bukti transfer tidak jelas, nominal tidak sesuai, dll."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Tidak ada pembayaran yang menunggu verifikasi.
            </div>
        @endif
    </div>

    <!-- Verified Payments -->
    <div class="tab-pane fade" id="verified">
        @if($verifiedPayments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Tanggal Verifikasi</th>
                            <th>Status Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($verifiedPayments as $order)
                            <tr>
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>{{ $order->user->name }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</td>
                                <td>{{ $order->updated_at->format('d M Y H:i') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($order->status == 'processing') bg-info
                                        @elseif($order->status == 'completed') bg-success
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-3">
                {{ $verifiedPayments->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada pembayaran yang terverifikasi.
            </div>
        @endif
    </div>
</div>
@endsection
