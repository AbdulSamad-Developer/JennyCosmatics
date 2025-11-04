@extends('layouts.app')

@section('content')
<h2 class="mb-4">Checkout</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Shipping Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required>{{ Auth::user()->address }}</textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cell_phone" class="form-label">Cell Phone</label>
                            <input type="text" class="form-control" id="cell_phone" name="cell_phone" value="{{ Auth::user()->cell_phone }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="work_phone" class="form-label">Work Phone (Optional)</label>
                            <input type="text" class="form-control" id="work_phone" name="work_phone" value="{{ Auth::user()->work_phone }}">
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-danger">Place Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Order Summary</h5>
            </div>
            <div class="card-body">
                @php $total = 0; @endphp
                @foreach($cart as $id => $details)
                @php $total += $details['price'] * $details['quantity'] @endphp
                <div class="d-flex justify-content-between mb-2">
                    <div>{{ $details['name'] }} x{{ $details['quantity'] }}</div>
                    <div>Rs. {{ number_format($details['price'] * $details['quantity'], 2) }}</div>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong>Rs. {{ number_format($total, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection