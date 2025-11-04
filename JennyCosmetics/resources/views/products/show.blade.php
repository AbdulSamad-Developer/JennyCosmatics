@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/400x400/f8d7da/000000?text='.$product->name }}" class="img-fluid rounded" alt="{{ $product->name }}">
    </div>
    <div class="col-md-6">
        <h1>{{ $product->name }}</h1>
        <p class="text-muted">Category: {{ $product->category->name }}</p>
        <h3 class="text-danger">Rs. {{ number_format($product->price, 2) }}</h3>
        <p>{{ $product->description }}</p>
        
        @if($product->stock > 0)
            <p class="text-success">In Stock: {{ $product->stock }}</p>
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="row g-3 align-items-center">
                @csrf
                <div class="col-auto">
                    <label for="quantity" class="col-form-label">Quantity:</label>
                </div>
                <div class="col-auto">
                    <input type="number" class="form-control" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-danger">Add to Cart</button>
                </div>
            </form>
        @else
            <p class="text-danger">Out of Stock</p>
        @endif
        
        <hr>
        <a href="{{ route('products.byCategory', $product->category_id) }}" class="btn btn-outline-secondary">View More {{ $product->category->name }}</a>
    </div>
</div>
@endsection