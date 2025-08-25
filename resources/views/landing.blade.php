@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4 text-center">Available Products</h2>

        @if($products->count())
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="text-muted">Code: {{ $product->code }}</p>
                                <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                                <p class="fw-bold">Price: ${{ number_format($product->price, 2) }}</p>
                                <span class="badge bg-success">Approved</span>
                            </div>
                            <div class="card-footer text-muted">
                                Added by: {{ $product->user->name }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center">
                No products available yet.
            </div>
        @endif
    </div>
@endsection
