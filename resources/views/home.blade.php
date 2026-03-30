@extends('layouts.app')

@section('title', 'Centella - Premium Products')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Welcome to Centella</h1>
                <p class="lead mb-4">Discover premium products at unbeatable prices. Fast delivery across Egypt.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#products" class="btn btn-light btn-lg px-5">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-lg px-5">
                        <i class="fas fa-shopping-cart me-2"></i>View Cart
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://i.pinimg.com/1200x/a4/db/af/a4dbaf6525d2f9689f8a0a2968dc3a7d.jpg" class="img-fluid" alt="Product">
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="products" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Featured Products</h2>
            <p class="lead text-muted">Best sellers this week</p>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 shadow-sm hover-shadow-lg transition-all border-0 overflow-hidden">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                        class="card-img-top" style="height:250px;object-fit:cover;" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title fw-bold mb-2">{{ $product->name }}</h5>
                        <p class="card-text text-muted flex-grow-1 mb-3">{{ Str::limit($product->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="h4 fw-bold text-success">{{ number_format($product->price, 2) }} EGP</span>
                            <span class="badge bg-primary">In Stock</span>
                        </div>

                        <!-- Add to Cart Form -->
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product[name]" value="{{ $product->name }}">
                            <input type="hidden" name="product[price]" value="{{ $product->price }}">
                            <input type="hidden" name="product[image]" value="{{ $product->image }}">
                            <div class="input-group">
                                <input type="number" name="quantity" value="1" min="1" max="10" class="form-control form-control-sm">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
                <h3 class="text-muted">No products available</h3>
                <p class="text-muted">Check back later for new arrivals</p>
            </div>
            @endforelse
        </div>

        @if($products->hasPages())
        <div class="row mt-5">
            <div class="col-12">
                {{ $products->links() }}
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                <h3 class="fw-bold">Fast Delivery</h3>
                <p>Within 24-48 hours</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                <h3 class="fw-bold">Secure Payment</h3>
                <p>100% safe transactions</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-exchange-alt fa-3x text-warning mb-3"></i>
                <h3 class="fw-bold">Easy Returns</h3>
                <p>30 days return policy</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-headset fa-3x text-info mb-3"></i>
                <h3 class="fw-bold">24/7 Support</h3>
                <p>Customer support anytime</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .hover-shadow-lg {
        transition: all 0.3s ease;
    }

    .hover-shadow-lg:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .bg-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>
@endpush