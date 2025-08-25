@extends('layouts.app')

@section('content')
    <h2>All Products</h2>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th><th>Vendor</th><th>Name</th><th>Price</th><th>Status</th><th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->user->name }}</td>
                <td>{{ $product->name }}</td>
                <td>${{ $product->price }}</td>
                <td>{{ ucfirst($product->status) }}</td>
                <td>
                    @if($product->status == 'pending')
                        <form action="{{ route('admin.products.approve', $product) }}" method="POST" class="d-inline">
                            @csrf <button class="btn btn-sm btn-success">Approve</button>
                        </form>
                        <form action="{{ route('admin.products.reject', $product) }}" method="POST" class="d-inline">
                            @csrf <button class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    @else
                        <span class="text-muted">Reviewed</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
