@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Your Cart</h2>

    @if(session('cart') && count($cart))
        @php $total = 0; @endphp

        <div class="row g-3">
            @foreach($cart as $id => $item)
                @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp

                <div class="col-12">
                    <div class="card d-flex flex-row align-items-center p-2">
                        <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $item['name'] }}" class="me-3" style="width:120px; height:80px; object-fit:cover">
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $item['name'] }}</div>
                            <div class="text-muted small">Price: ₹{{ $item['price'] }}</div>
                        </div>

                        <div class="px-3">
                            <form method="POST" action="{{ route('cart.update') }}" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm me-2" style="width:80px">
                                <button class="btn btn-sm btn-outline-primary">Update</button>
                            </form>
                        </div>

                        <div class="px-3 text-end">
                            <div class="fw-bold">₹{{ $subtotal }}</div>
                            <form method="POST" action="{{ route('cart.remove') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button class="btn btn-sm btn-danger mt-2">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center p-3 bg-white border rounded">
                    <div>
                        <a href="/" class="btn btn-secondary">Continue Shopping</a>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Total</div>
                        <div class="h5 mb-0">₹{{ $total }}</div>
                        <a href="/checkout" class="btn btn-success mt-2">Checkout</a>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="empty-state text-center">
            <h4>Your cart is empty</h4>
            <p class="text-muted">Add items from the shop to get started.</p>
            <a href="/" class="btn btn-primary mt-2">Start Shopping</a>
        </div>
    @endif

@endsection

