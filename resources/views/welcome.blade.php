@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container">
    <div class="hero-section text-center py-5 animate-fade-in">
        <h1 class="display-4 fw-bold mb-4">Welcome to Modern E-Commerce</h1>
        <p class="lead mb-5">Discover premium products at unbeatable prices</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4">Shop Now</a>
    </div>

    <div class="features-section py-5 animate-fade-in">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card p-4 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-truck fa-3x text-primary"></i>
                    </div>
                    <h3>Fast Delivery</h3>
                    <p>Get your products delivered quickly and safely</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-4 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt fa-3x text-primary"></i>
                    </div>
                    <h3>Secure Payment</h3>
                    <p>Shop with confidence using our secure payment system</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-4 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-headset fa-3x text-primary"></i>
                    </div>
                    <h3>24/7 Support</h3>
                    <p>Our customer service team is always ready to help</p>
                </div>
            </div>
        </div>
    </div>

    <div class="new-arrivals py-5 animate-fade-in">
        <h2 class="text-center mb-4">New Arrivals</h2>
        <div class="row g-4">
            @foreach($newProducts as $product)
            <div class="col-md-3">
                <div class="product-card">
                    <div class="product-image" style="background-image: url('{{ $product->image }}')"></div>
                    <div class="p-3">
                        <h5 class="mb-1">{{ $product->name }}</h5>
                        <p class="text-muted mb-2">${{ number_format($product->price, 2) }}</p>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="testimonials py-5 animate-fade-in">
        <h2 class="text-center mb-4">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="testimonial-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Customer" class="rounded-circle me-3" width="60">
                        <div>
                            <h5 class="mb-0">Sarah Johnson</h5>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                    <p class="fst-italic">"Amazing products and excellent customer service. I'll definitely be shopping here again!"</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Customer" class="rounded-circle me-3" width="60">
                        <div>
                            <h5 class="mb-0">Michael Chen</h5>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                    <p class="fst-italic">"The quality of the products exceeded my expectations. Fast shipping and great prices!"</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Customer" class="rounded-circle me-3" width="60">
                        <div>
                            <h5 class="mb-0">Emily Rodriguez</h5>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                    <p class="fst-italic">"I've been a customer for years and I'm always impressed with the quality and service."</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection