@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-cash-stack"></i> Upload Bukti Pembayaran
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Order Summary -->
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle"></i> Detail Pesanan</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>No. Order:</strong> #{{ $order->id }}</p>
                                <p class="mb-1"><strong>Tanggal Order:</strong> {{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Total Pembayaran:</strong></p>
                                <h4 class="text-primary mb-0">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-bank"></i> Informasi Pembayaran</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Silakan transfer ke salah satu rekening berikut:</strong></p>
                            
                            <div class="mb-3">
                                <div class="border rounded p-3 mb-2">
                                    <strong>Bank BCA</strong><br>
                                    No. Rek: <code>1234567890</code><br>
                                    A/n: BookStore Indonesia
                                </div>
                                
                                <div class="border rounded p-3 mb-2">
                                    <strong>Bank Mandiri</strong><br>
                                    No. Rek: <code>0987654321</code><br>
                                    A/n: BookStore Indonesia
                                </div>
                                
                                <div class="border rounded p-3">
                                    <strong>E-Wallet (OVO/GoPay/Dana)</strong><br>
                                    No. HP: <code>081234567890</code><br>
                                    A/n: BookStore Indonesia
                                </div>
                            </div>

                            <div class="alert alert-warning mb-0">
                                <small>
                                    <i class="bi bi-exclamation-triangle"></i>
                                    <strong>Penting:</strong> Upload bukti transfer dengan jelas. 
                                    Pesanan akan diproses setelah pembayaran diverifikasi oleh admin.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <form action="{{ route('payment.submit', $order) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="bank_transfer">Transfer Bank (BCA/Mandiri)</option>
                                <option value="e_wallet">E-Wallet (OVO/GoPay/Dana)</option>
                                <option value="cash">Bayar Tunai (COD)</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">Bukti Pembayaran <span class="text-danger">*</span></label>
                            <input type="file" name="payment_proof" id="payment_proof" 
                                   class="form-control @error('payment_proof') is-invalid @enderror" 
                                   accept="image/*" required>
                            <small class="text-muted">Format: JPG, PNG (Max: 2MB)</small>
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-2" style="display: none;">
                                <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_notes" class="form-label">Catatan (Opsional)</label>
                            <textarea name="payment_notes" id="payment_notes" rows="3" 
                                      class="form-control @error('payment_notes') is-invalid @enderror" 
                                      placeholder="Contoh: Transfer dari rekening atas nama..."></textarea>
                            @error('payment_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-upload"></i> Upload Bukti Pembayaran
                            </button>
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Bayar Nanti
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Image preview
    document.getElementById('payment_proof').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
