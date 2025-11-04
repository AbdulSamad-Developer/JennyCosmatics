@extends('layouts.app')

@section('content')
<h2 class="mb-4">Search Results for "{{ $query }}"</h2>

@if(count($products) > 0)
<div class="row">
    @foreach($products as $product)
    <div class="col-md-3 mb-4">
        <div class="card product-card h-100">
            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200/f8d7da/000000?text='.$product->name }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                <p class="card-text"><strong>Rs. {{ number_format($product->price, 2) }}</strong></p>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-danger btn-sm">View Details</a>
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
    No products found for "{{ $query }}". <a href="{{ url('/') }}">Browse all products</a>
</div>
@endif
@endsection