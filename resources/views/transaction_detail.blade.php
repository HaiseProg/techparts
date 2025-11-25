@extends('layouts')

@section('title', 'Transaction Detail | TechPartsHub')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Transaction Detail</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Transaction ID</h6>
                            <p class="mb-0">{{ $transaction->transaction_id }}</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6 class="text-muted">Date</h6>
                            <p class="mb-0">{{ $transaction->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Customer Information</h6>
                            <p class="mb-1"><strong>{{ $transaction->customer_name }}</strong></p>
                            <p class="mb-1">{{ $transaction->customer_email }}</p>
                            @if($transaction->customer_phone)
                                <p class="mb-0">{{ $transaction->customer_phone }}</p>
                            @endif
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6 class="text-muted">Status</h6>
                            <span class="badge bg-{{ $transaction->status == 'completed' ? 'success' : ($transaction->status == 'cancelled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-muted mb-3">Product Details</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($transaction->product->picture_id && file_exists(public_path('storage/'. $transaction->product->picture_id)))
                                                <img src="{{ asset('storage/'. $transaction->product->picture_id) }}"
                                                     alt="{{ $transaction->product->name }}"
                                                     class="me-2"
                                                     width="50">
                                            @endif
                                            <div>
                                                <strong>{{ $transaction->product->name }}</strong><br>
                                                <small class="text-muted">{{ $transaction->product->cat }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $transaction->quantity }}</td>
                                    <td class="text-end">₱{{ number_format($transaction->unit_price, 2) }}</td>
                                    <td class="text-end">₱{{ number_format($transaction->total_amount, 2) }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total Amount</strong></td>
                                    <td class="text-end"><strong>₱{{ number_format($transaction->total_amount, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('transaction.list') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        
                        @if($transaction->status == 'pending')
                        <div>
                            <form action="{{ route('transaction.update-status', $transaction->transaction_id) }}" 
                                  method="POST" 
                                  class="d-inline-block me-2">
                                @csrf
                                @method('PUT')
                                <button type="submit" 
                                        name="status" 
                                        value="completed" 
                                        class="btn btn-success"
                                        onclick="return confirm('Mark this transaction as completed?')">
                                    <i class="bi bi-check-circle"></i> Complete
                                </button>
                            </form>

                            <form action="{{ route('transaction.update-status', $transaction->transaction_id) }}" 
                                  method="POST" 
                                  class="d-inline-block">
                                @csrf
                                @method('PUT')
                                <button type="submit" 
                                        name="status" 
                                        value="cancelled" 
                                        class="btn btn-danger"
                                        onclick="return confirm('Cancel this transaction? This will return the items to inventory.')">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection