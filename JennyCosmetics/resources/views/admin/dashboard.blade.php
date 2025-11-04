@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Admin Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\Product::count() }}</h5>
                <p class="card-text">Total Products</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\Category::count() }}</h5>
                <p class="card-text">Total Categories</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\Order::count() }}</h5>
                <p class="card-text">Total Orders</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\User::count() }}</h5>
                <p class="card-text">Total Users</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.categories') }}" class="btn btn-outline-primary">Manage Categories</a>
                    <a href="{{ route('admin.products') }}" class="btn btn-outline-success">Manage Products</a>
                    <a href="{{ route('admin.reports.top-products') }}" class="btn btn-outline-info">View Top Products</a>
                    <a href="{{ route('admin.reports.top-customers') }}" class="btn btn-outline-warning">View Top Customers</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Backup Database</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.backup') }}" method="POST">
                    @csrf
                    <p>Create a backup of the database for safety.</p>
                    <button type="submit" class="btn btn-outline-danger">Backup Now</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection