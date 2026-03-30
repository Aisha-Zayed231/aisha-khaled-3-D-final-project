@extends('layouts.simple')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row align-items-center mb-5">
        <div class="col">
            <h1 class="display-5 fw-bold mb-0">Shopping Cart</h1>
            <p class="text-muted mb-0">Review your items before checkout</p>
        </div>
        <div class="col-auto">
            <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @php $cart = session('cart', []); $grandTotal = 0; @endphp

    @if(empty($cart))
    <div class="row justify-content-center py-5 my-5">
        <div class="col-md-6 text-center">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
            <h2 class="fw-light text-muted mb-3">Your cart is empty</h2>
            <p class="text-muted mb-4">Add some products to get started</p>
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Start Shopping
            </a>
        </div>
    </div>
    @else
    <div class="card shadow-lg border-0 overflow-hidden">
        <div class="card-header bg-primary text-white py-4">
            <h3 class="mb-0">
                <i class="fas fa-list me-2"></i>Your Items ({{ count($cart) }})
            </h3>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="fw-semibold text-muted small text-uppercase">Product</th>
                        <th class="fw-semibold text-muted small text-center text-uppercase">Price</th>
                        <th class="fw-semibold text-muted small text-center text-uppercase">Quantity</th>
                        <th class="fw-semibold text-muted small text-end text-uppercase">Total</th>
                        <th class="fw-semibold text-muted small text-end text-uppercase">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $grandTotal += $subtotal;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if(isset($item['image']) && $item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" class="rounded me-3" style="width:60px;height:60px;object-fit:cover;">
                                @endif
                                <div>
                                    <h6 class="mb-1 fw-semibold">{{ $item['name'] }}</h6>
                                    <small class="text-muted">{{ number_format($item['price'], 2) }} EGP</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center fw-bold text-success">{{ number_format($item['price'], 2) }} EGP</td>
                        <td class="text-center">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="document.querySelector('#qty-{{ $id }}').stepDown();document.querySelector('#update-{{ $id }}').click();">-</button>
                                    <input type="number" id="qty-{{ $id }}" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control text-center">
                                    <button type="button" class="btn btn-outline-secondary" onclick="document.querySelector('#qty-{{ $id }}').stepUp();document.querySelector('#update-{{ $id }}').click();">+</button>
                                    <button type="submit" id="update-{{ $id }}" class="d-none">Update</button>
                                </div>
                            </form>
                        </td>
                        <td class="text-end fw-bold text-primary">{{ number_format($subtotal, 2) }} EGP</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('cart.remove', $id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm p-2" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr class="fw-bold border-top">
                        <th colspan="3" class="text-end text-uppercase fs-5 text-muted">Grand Total</th>
                        <th class="text-success fs-1 text-end">{{ number_format($grandTotal, 2) }} <span class="fs-5">EGP</span></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Buttons -->
        <div class="card-footer bg-light p-4 border-top">
            <div class="d-flex flex-column flex-md-row justify-content-md-end gap-3">
                <form method="POST" action="{{ route('cart.clear') }}" class="mb-2 mb-md-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-lg px-4"
                        onclick="return confirm('Are you sure you want to clear entire cart?')">
                        <i class="fas fa-trash-alt me-2"></i>Clear All
                    </button>
                </form>
                <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg px-5">
                    <i class="fas fa-credit-card me-2"></i>Checkout Securely
                    <span class="badge bg-light text-dark ms-2">{{ number_format($grandTotal, 0) }} EGP</span>
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .btn-outline-secondary {
        border-color: #dee2e6 !important;
    }

    .btn-outline-secondary:hover {
        background-color: #f8f9fa;
    }

    .table th {
        border-top: none;
    }

    .card {
        border-radius: 20px;
    }
</style>
@endsection