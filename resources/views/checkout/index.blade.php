@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1>Checkout</h1>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Cart
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success text-center">
                    <h4>Order completed successfully!</h4>
                    <p>Thank you for your purchase.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
            @else
                @php $cart = session('cart', []); @endphp

                @if(empty($cart))
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                        <h4>Your cart is empty!</h4>
                        <a href="{{ route('cart.index') }}" class="btn btn-primary">View Cart</a>
                    </div>
                @else
                    <div class="row">
                        <div class="col-md-8">
                            <form action="{{ route('checkout.store') }}" method="POST">
                                @csrf
                                <div class="card shadow">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Customer Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control @error('name')is-invalid @enderror" required value="{{ old('name') }}">
                                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Phone <span class="text-danger">*</span></label>
                                                <input type="tel" name="phone" class="form-control @error('phone')is-invalid @enderror" required value="{{ old('phone') }}">
                                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control @error('email')is-invalid @enderror" value="{{ old('email') }}">
                                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Payment Method <span class="text-danger">*</span></label>
                                                <select name="payment_method" class="form-select @error('payment_method')is-invalid @enderror" required>
                                                    <option value="">Choose...</option>
                                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash on Delivery</option>
                                                    <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit Card</option>
                                                    <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Payment</option>
                                                </select>
                                                @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label fw-bold">Delivery Address <span class="text-danger">*</span></label>
                                                <textarea name="address" class="form-control @error('address')is-invalid @enderror" rows="4" required>{{ old('address') }}</textarea>
                                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-success btn-lg px-5">
                                        <i class="fas fa-check me-2"></i>Complete Order
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card shadow sticky-top" style="top:20px;">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">Order Summary</h5>
                                </div>
                                <div class="card-body">
                                    @foreach($cart as $item)
                                        <div class="d-flex justify-content-between py-2 border-bottom">
                                            <div>
                                                <div class="fw-semibold">{{ $item['name'] }}</div>
                                                <small>{{ $item['quantity'] }} x ${{ number_format($item['price'], 2) }}</small>
                                            </div>
                                            <div class="fw-bold">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                        </div>
                                    @endforeach
                                    <hr class="my-3">
                                    <div class="d-flex justify-content-between fs-4 fw-bold">
                                        <span>Total:</span>
                                        <span class="text-success">${{ number_format(array_sum(array_column($cart, 'price')) * array_sum(array_column($cart, 'quantity')), 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection