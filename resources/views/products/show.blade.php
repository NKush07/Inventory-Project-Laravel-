@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 700px">
    <div class="card-header bg-dark text-white d-flex justify-content-between">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Product Details</h5>
        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Name</th><td>{{ $product->name }}</td></tr>
            <tr><th>Category</th><td>{{ $product->category }}</td></tr>
            <tr><th>Quantity</th><td>{{ $product->quantity }}</td></tr>
            <tr><th>Price</th><td>₹{{ number_format($product->price, 2) }}</td></tr>
            <tr><th>Supplier</th><td>{{ $product->supplier ?? '—' }}</td></tr>
            <tr><th>Description</th><td>{{ $product->description ?? '—' }}</td></tr>
            <tr><th>Added On</th><td>{{ $product->created_at->format('d M Y') }}</td></tr>
        </table>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>
</div>
@endsection
