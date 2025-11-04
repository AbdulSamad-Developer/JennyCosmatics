@extends('layouts.admin')

@section('title', 'Top Customers')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Top 10 Customers</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Customer Name</th>
                        <th>Total Spent</th>
                        <th>Total Orders</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topCustomers as $index => $customer)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>Rs. {{ number_format($customer->total_spent, 2) }}</td>
                        <td>{{ $customer->orders_count ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection