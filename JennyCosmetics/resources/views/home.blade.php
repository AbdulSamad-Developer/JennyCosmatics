@extends('layouts.app')

@section('content')
    @if(isset($featuredProducts) && count($featuredProducts) > 0)
        <h2 class="mb-4">Featured Products</h2>
        <div class="row">
            @foreach($featuredProducts as $product)
                <div class="col-md-3 mb-4">
                    <div class="card product-card h-100">
                        {{-- Multiple methods try karo --}}
                        @if($product->image)
                            {{-- Method 1: Direct path --}}
                            <img src="{{ asset($product->image) }}"
                                onerror="this.onerror=null; this.src='{{ asset('storage/' . $product->image) }}'" class="card-img-top"
                                alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x200/f8d7da/000000?text={{ urlencode($product->name) }}"
                                class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                            <p class="card-text"><strong>Rs. {{ number_format($product->price, 2) }}</strong></p>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-danger btn-sm">View
                                Details</a>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            <h4>Welcome to Jenny's Cosmetics & Jewelry!</h4>
            <p>No featured products available yet. Please check back later or contact the administrator.</p>
            @auth
                @if(Auth::user()->email === 'admin@jennycosmetics.com')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Go to Admin Panel</a>
                @endif
            @endauth
        </div>
    @endif
@endsection