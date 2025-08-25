@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>My Products</h2>
        <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th><th>Name</th><th>Code</th><th>Price</th><th>Status</th><th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->code }}</td>
                <td>${{ $product->price }}</td>
                <td><span class="badge bg-{{ $product->status == 'approved' ? 'success' : ($product->status == 'pending' ? 'warning' : 'danger') }}">
                {{ ucfirst($product->status) }}
            </span></td>
                <td>
                    <a href="{{ route('vendor.products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('vendor.products.destroy', $product) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
