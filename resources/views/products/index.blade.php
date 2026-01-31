@extends('layouts.app')

@section('content')
    <section style="padding: 4rem 0;">
        <div class="container">
            <div style="margin-bottom: 4rem;">
                <h1 style="font-size: 3rem; margin-bottom: 1rem;">
                    @if(isset($category))
                        {{ $category->name }}
                    @else
                        Our Market
                    @endif
                </h1>
                <p style="opacity: 0.6;">Discover our full range of fresh products.</p>
            </div>

            <div style="display: grid; grid-template-columns: 280px 1fr; gap: 4rem;">
                <!-- Filters Sidebar -->
                <aside>
                    <div
                        style="background: var(--bg-white); padding: 2rem; border-radius: 24px; position: sticky; top: 120px; border: 1px solid var(--glass-border);">
                        <h3 style="margin-bottom: 1.5rem;">Categories</h3>
                        <ul style="display: flex; flex-direction: column; gap: 1rem;">
                            <li>
                                <a href="{{ route('products.index') }}"
                                    style="{{ !isset($category) ? 'color: var(--primary); font-weight: 700;' : '' }}">
                                    All Products
                                </a>
                            </li>
                            @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('categories.show', $cat->slug) }}"
                                        style="{{ (isset($category) && $category->id == $cat->id) ? 'color: var(--primary); font-weight: 700;' : '' }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <h3 style="margin: 2.5rem 0 1.5rem;">Price Range</h3>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <!-- Simple price filter placeholder -->
                            <input type="range" min="0" max="1000" step="10"
                                style="width: 100%; accent-color: var(--primary);">
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; opacity: 0.6;">
                                <span>0€</span>
                                <span>1000€</span>
                            </div>
                        </div>

                        <button class="btn btn-primary"
                            style="width: 100%; margin-top: 2rem; justify-content: center;">Apply Filters</button>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <p style="opacity: 0.6;">Showing {{ $products->firstItem() }} - {{ $products->lastItem() }} of
                            {{ $products->total() }} results
                        </p>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <span style="font-size: 0.9rem; opacity: 0.6;">Sort by:</span>
                            <select
                                style="padding: 0.5rem 1rem; border-radius: 10px; border: 1px solid var(--glass-border); background: var(--bg-white); outline: none;">
                                <option>Latest</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 2rem;">
                        @foreach($products as $product)
                            <div class="product-card"
                                style="background: var(--bg-white); border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid var(--glass-border);">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ asset($product->primaryImage->path) }}" alt="{{ $product->name }}"
                                        style="width: 100%; height: 200px; object-fit: cover;">
                                </a>
                                <div style="padding: 1.25rem;">
                                    <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem; font-weight: 700;">
                                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span
                                            style="font-weight: 800; font-size: 1.25rem;">{{ number_format($product->price, 2) }}€</span>
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary"
                                                style="padding: 0.5rem; border-radius: 10px;">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5">
                                                    <line x1="12" y1="5" x2="12" y2="19" />
                                                    <line x1="5" y1="12" x2="19" y2="12" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top: 4rem;">
                        {{ $products->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        select:focus {
            border-color: var(--primary);
        }
    </style>
@endsection