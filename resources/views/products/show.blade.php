@extends('layouts.app')

@section('content')
    <section style="padding: 4rem 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
                <!-- Images -->
                <div class="product-gallery">
                    <div
                        style="border-radius: 30px; overflow: hidden; background: var(--bg-white); border: 1px solid var(--glass-border); margin-bottom: 1.5rem;">
                        <img src="{{ asset($product->primaryImage->path) }}" alt="{{ $product->name }}" id="main-image"
                            style="width: 100%; height: 500px; object-fit: cover;">
                    </div>
                    <div style="display: flex; gap: 1rem;">
                        @foreach($product->images as $img)
                            <div class="thumb"
                                style="width: 80px; height: 80px; border-radius: 15px; overflow: hidden; border: 2px solid {{ $img->is_primary ? 'var(--primary)' : 'transparent' }}; cursor: pointer;">
                                <img src="{{ asset($img->path) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;"
                                    onclick="document.getElementById('main-image').src = this.src">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Info -->
                <div class="product-info">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <span
                            style="background: rgba(16, 185, 129, 0.1); color: var(--primary); padding: 0.5rem 1rem; border-radius: 50px; font-weight: 700; font-size: 0.8rem;">
                            {{ $product->category->name }}
                        </span>
                        @if($product->stock > 0)
                            <span style="color: #059669; font-size: 0.9rem; font-weight: 600;">In Stock
                                ({{ $product->stock }})</span>
                        @else
                            <span style="color: #DC2626; font-size: 0.9rem; font-weight: 600;">Out of Stock</span>
                        @endif
                    </div>

                    <h1 style="font-size: 3rem; font-weight: 800; margin-bottom: 1.5rem;">{{ $product->name }}</h1>

                    <div style="font-size: 2.5rem; font-weight: 800; margin-bottom: 2rem;">
                        {{ number_format($product->price, 2) }}€
                    </div>

                    <p style="font-size: 1.1rem; opacity: 0.7; margin-bottom: 3rem; line-height: 1.6;">
                        {{ $product->description }}
                    </p>

                    <div style="display: flex; gap: 1.5rem; margin-bottom: 3rem;">
                        <div
                            style="display: flex; align-items: center; background: var(--bg-light); border-radius: 12px; padding: 0.5rem;">
                            <button class="qty-btn" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                            <input type="number" value="1" min="1" max="{{ $product->stock }}"
                                style="width: 50px; text-align: center; border: none; background: transparent; font-weight: 700; font-size: 1.1rem; outline: none;">
                            <button class="qty-btn" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                        </div>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-primary"
                                style="width: 100%; height: 100%; justify-content: center; font-size: 1.1rem;">
                                Add to Cart
                            </button>
                        </form>
                    </div>

                    <div
                        style="padding: 2rem; background: var(--bg-light); border-radius: 20px; border: 1px dashed var(--glass-border);">
                        <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                            <div style="color: var(--primary);">🚛</div>
                            <div><strong>Free Shipping</strong> on orders over 50€</div>
                        </div>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <div style="color: var(--primary);">🛡️</div>
                            <div><strong>100% Organic</strong> certified products</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div style="margin-top: 8rem;">
                <h2 style="font-size: 2rem; margin-bottom: 3rem;">Related Products</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 2.5rem;">
                    @foreach($relatedProducts as $rel)
                        <div class="product-card"
                            style="background: var(--bg-white); border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid var(--glass-border);">
                            <a href="{{ route('products.show', $rel->slug) }}">
                                <img src="{{ asset($rel->primaryImage->path) }}" alt="{{ $rel->name }}"
                                    style="width: 100%; height: 220px; object-fit: cover;">
                            </a>
                            <div style="padding: 1.5rem;">
                                <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem; font-weight: 700;">
                                    <a href="{{ route('products.show', $rel->slug) }}">{{ $rel->name }}</a>
                                </h3>
                                <div style="font-weight: 800; font-size: 1.25rem;">{{ number_format($rel->price, 2) }}€</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .qty-btn {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: none;
            background: var(--bg-white);
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: var(--primary);
            color: white;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
    </style>
@endsection