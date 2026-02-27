@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6">
            @php $primary = $product->images->first()?->path ?? $product->image; @endphp
            @if($primary)
                <img src="{{ \Illuminate\Support\Str::startsWith($primary,'http') ? $primary : asset('storage/'.$primary) }}" class="img-fluid" alt="{{ $product->name }}">
            @else
                <img src="https://via.placeholder.com/600?text={{ urlencode($product->name) }}" class="img-fluid" alt="{{ $product->name }}">
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">Category: {{ $product->category?->name }}</p>
            <p>{{ $product->description }}</p>
            <p class="fw-bold fs-4">Price: ₱{{ number_format($product->price,2) }}</p>
            <p>Stock: {{ $product->stock }}</p>
            @auth
            <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="input-group" style="max-width:120px;">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                    <button class="btn btn-success">Add</button>
                </div>
            </form>
            @else
                <p><a href="{{ route('login') }}" class="btn btn-primary">Log in to purchase</a></p>
            @endauth
        </div>
    </div>

    <!-- Reviews Section -->
    @include('products.reviews')
</div>
@endsection