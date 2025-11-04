@extends('layouts.app')

@section('content')
<h2 class="mb-4">Shopping Cart</h2>

@if(count($cart) > 0)
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $id => $details)
            @php $total += $details['price'] * $details['quantity'] @endphp
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <img src="{{ $details['image'] ? asset('storage/'.$details['image']) : 'https://via.placeholder.com/50x50/f8d7da/000000?text=Product' }}" width="50" height="50" class="me-2">
                        {{ $details['name'] }}
                    </div>
                </td>
                <td>Rs. {{ number_format($details['price'], 2) }}</td>
                <td>
                    <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control form-control-sm" style="width: 70px;" onchange="this.form.submit()">
                    </form>
                </td>
                <td>Rs. {{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                <td>
                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-outline-danger">Remove</a>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                <td colspan="2"><strong>Rs. {{ number_format($total, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>
</div>

<div class="d-flex justify-content-between">
    <a href="{{ url('/') }}" class="btn btn-outline-secondary">Continue Shopping</a>
    <a href="{{ route('checkout.index') }}" class="btn btn-danger">Proceed to Checkout</a>
</div>
@else
<div class="alert alert-info">
    Your cart is empty. <a href="{{ url('/') }}">Start shopping</a>
</div>
@endif
@endsection