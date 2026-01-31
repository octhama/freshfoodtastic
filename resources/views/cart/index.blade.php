@extends('layouts.app')

@section('content')
    <section style="padding: 4rem 0;">
        <div class="container">
            <h1 style="font-size: 3rem; margin-bottom: 3rem;">Your Shopping Cart</h1>

            @if(count($cart) > 0)
                <div style="display: grid; grid-template-columns: 1fr 350px; gap: 4rem;">
                    <!-- Cart Items -->
                    <div>
                        <div
                            style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 50px; padding: 1rem 2rem; background: var(--bg-white); border-radius: 15px; margin-bottom: 2rem; font-weight: 700; opacity: 0.6; font-size: 0.9rem;">
                            <div>Product</div>
                            <div>Price</div>
                            <div>Quantity</div>
                            <div>Total</div>
                            <div></div>
                        </div>

                        @foreach($cart as $id => $item)
                            <div
                                style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 50px; align-items: center; padding: 2rem; background: var(--bg-white); border-radius: 20px; margin-bottom: 1.5rem; transition: all 0.3s ease; border: 1px solid var(--glass-border);">
                                <div style="display: flex; gap: 1.5rem; align-items: center;">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}"
                                        style="width: 80px; height: 80px; border-radius: 12px; object-fit: cover;">
                                    <div>
                                        <h4 style="font-weight: 700;">{{ $item['name'] }}</h4>
                                        <p style="font-size: 0.8rem; opacity: 0.6;">SKU: {{ $id }}</p>
                                    </div>
                                </div>
                                <div style="font-weight: 600;">{{ number_format($item['price'], 2) }}€</div>
                                <div>
                                    <form action="{{ route('cart.update', $id) }}" method="POST"
                                        style="display: flex; gap: 0.5rem;">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                            style="width: 60px; padding: 0.5rem; border-radius: 8px; border: 1px solid var(--glass-border); text-align: center;"
                                            onchange="this.form.submit()">
                                    </form>
                                </div>
                                <div style="font-weight: 800; color: var(--primary);">
                                    {{ number_format($item['price'] * $item['quantity'], 2) }}€
                                </div>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        style="background: none; border: none; color: #DC2626; cursor: pointer; opacity: 0.5; transition: opacity 0.2s;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path
                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary -->
                    <aside>
                        <div
                            style="background: var(--bg-white); padding: 2.5rem; border-radius: 30px; position: sticky; top: 120px; border: 1px solid var(--glass-border); box-shadow: var(--shadow-lg);">
                            <h3 style="margin-bottom: 2rem;">Order Summary</h3>

                            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; opacity: 0.7;">
                                <span>Subtotal</span>
                                <span>{{ number_format($total, 2) }}€</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; opacity: 0.7;">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; opacity: 0.7;">
                                <span>Taxes</span>
                                <span>0.00€</span>
                            </div>

                            <div
                                style="display: flex; justify-content: space-between; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid var(--bg-light); margin-bottom: 2.5rem;">
                                <span style="font-size: 1.25rem; font-weight: 700;">Total</span>
                                <span
                                    style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">{{ number_format($total, 2) }}€</span>
                            </div>

                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary"
                                    style="width: 100%; height: 60px; justify-content: center; font-size: 1.1rem;">
                                    Proceed to Checkout
                                </button>
                            </form>

                            <a href="{{ route('products.index') }}"
                                style="display: block; text-align: center; margin-top: 1.5rem; opacity: 0.6; font-size: 0.9rem;">
                                Continue Shopping
                            </a>
                        </div>
                    </aside>
                </div>
            @else
                <div
                    style="text-align: center; padding: 10rem 0; background: var(--bg-white); border-radius: 40px; border: 1px dashed var(--glass-border);">
                    <div style="font-size: 4rem; opacity: 0.3; margin-bottom: 2rem;">🛒</div>
                    <h2 style="margin-bottom: 1rem;">Your cart is empty</h2>
                    <p style="opacity: 0.6; margin-bottom: 3rem;">Looks like you haven't added anything to your cart yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary" style="padding: 1rem 2.5rem;">Start
                        Shopping</a>
                </div>
            @endif
        </div>
    </section>
@endsection