@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero" style="padding: 4rem 0; overflow: hidden;">
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="hero-text animate-fade-in">
                <h1 style="font-size: 4rem; line-height: 1.1; margin-bottom: 1.5rem; font-weight: 800;">
                    {!! __('messages.welcome', ['word' => '<span style="color: var(--primary);">' . (app()->getLocale() == 'en' ? 'Organic' : 'biologiques') . '</span>']) !!}
                </h1>
                <p style="font-size: 1.25rem; opacity: 0.8; margin-bottom: 2.5rem; max-width: 500px;">
                    {{ __('messages.hero_desc') }}
                </p>
                <div style="display: flex; gap: 1rem;">
                    <a href="{{ route('products.index') }}" class="btn btn-primary"
                        style="padding: 1rem 2rem; font-size: 1.1rem;">{{ __('messages.shop_market') }}</a>
                    <a href="#featured" class="btn btn-outline"
                        style="padding: 1rem 2rem; font-size: 1.1rem;">{{ __('messages.view_featured') }}</a>
                </div>

                <div style="display: flex; gap: 3rem; margin-top: 4rem;">
                    <div>
                        <h3 style="font-size: 1.5rem;">500+</h3>
                        <p style="opacity: 0.6; font-size: 0.9rem;">{{ __('messages.products') }}</p>
                    </div>
                    <div>
                        <h3 style="font-size: 1.5rem;">50+</h3>
                        <p style="opacity: 0.6; font-size: 0.9rem;">{{ __('messages.farmers') }}</p>
                    </div>
                    <div>
                        <h3 style="font-size: 1.5rem;">24/7</h3>
                        <p style="opacity: 0.6; font-size: 0.9rem;">{{ __('messages.support') }}</p>
                    </div>
                </div>
            </div>

            <div class="hero-image animate-fade-in" style="position: relative; animation-delay: 0.2s;">
                <div
                    style="background: linear-gradient(135deg, var(--primary), #34D399); width: 450px; height: 450px; border-radius: 40px; transform: rotate(10deg); position: absolute; z-index: -1; opacity: 0.2;">
                </div>
                <img src="{{ asset('images/products/homecake.jpeg') }}" alt="Fresh Food"
                    style="width: 100%; height: 500px; object-fit: cover; border-radius: 40px; box-shadow: var(--shadow-lg);">

                <div
                    style="position: absolute; bottom: 40px; left: -20px; background: var(--bg-white); padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow-lg); display: flex; gap: 1rem; align-items: center; border: 1px solid var(--glass-border);">
                    <div style="background: #FEF3C7; padding: 0.75rem; border-radius: 12px; color: #D97706;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Top Rated</div>
                        <div style="font-size: 0.8rem; opacity: 0.6;">4.9 stars reviews</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section style="padding: 6rem 0; background: var(--bg-white);">
        <div class="container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">{{ __('messages.shop_by_category') }}</h2>
                <p style="opacity: 0.6;">Select from our fresh categories</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 2rem;">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="cat-card"
                        style="text-align: center; padding: 2rem; border-radius: 24px; background: var(--bg-light); transition: all 0.3s ease; display: block; border: 1px solid transparent;">
                        <div style="font-size: 2rem; margin-bottom: 1rem;">
                            @if($category->name == 'Vin') 🍷 @elseif($category->name == 'Miel') 🍯
                            @elseif($category->name == 'Jam') 🍓 @elseif($category->name == 'Fruit') 🍎
                            @elseif($category->name == 'Cookie') 🍪 @elseif($category->name == 'Legume') 🥦 @else 🛒 @endif
                        </div>
                        <h4 style="font-weight: 700;">{{ $category->name }}</h4>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="featured" style="padding: 6rem 0;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
                <div>
                    <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">{{ __('messages.featured_products') }}</h2>
                    <p style="opacity: 0.6;">Our hand-picked deals for you</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline">{{ __('messages.view_all') }}</a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2.5rem;">
                @foreach($featuredProducts as $product)
                    <div class="product-card"
                        style="background: var(--bg-white); border-radius: 30px; overflow: hidden; box-shadow: var(--shadow); transition: all 0.3s ease; border: 1px solid var(--glass-border); position: relative;">
                        <a href="{{ route('products.show', $product->slug) }}">
                            <img src="{{ asset($product->primaryImage->path) }}" alt="{{ $product->name }}"
                                style="width: 100%; height: 240px; object-fit: cover;">
                        </a>
                        <div style="padding: 1.5rem;">
                            <span
                                style="font-size: 0.8rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 1px;">{{ $product->category->name }}</span>
                            <h3 style="font-size: 1.25rem; margin: 0.5rem 0 1rem; font-weight: 700;">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span
                                    style="font-size: 1.5rem; font-weight: 800; color: var(--text-dark);">{{ number_format($product->price, 2) }}€</span>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary" style="padding: 0.6rem; border-radius: 12px;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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
        </div>
    </section>

    <!-- Newsletter -->
    <section style="padding: 4rem 0;">
        <div class="container">
            <div style="background: var(--primary); border-radius: 40px; padding: 4rem; text-align: center; color: white;">
                <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">{{ __('messages.get_off') }}</h2>
                <p style="margin-bottom: 2.5rem; opacity: 0.9; max-width: 600px; margin-left: auto; margin-right: auto;">
                    {{ __('messages.newsletter_desc') }}
                </p>
                <form style="display: flex; gap: 1rem; max-width: 500px; margin: 0 auto;">
                    <input type="email"
                        placeholder="{{ __('messages.email_placeholder', ['default' => 'Your email address']) }}"
                        style="flex: 1; padding: 1rem 1.5rem; border-radius: 15px; border: none; outline: none; background: rgba(255,255,255,0.9); color: #111;">
                    <button type="submit" class="btn btn-newsletter">
                        {{ __('messages.subscribe') }}
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection

@section('styles')
    <style>
        .cat-card:hover {
            transform: translateY(-5px);
            background: var(--bg-white);
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .product-card img {
            transition: transform 0.5s ease;
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        .btn-newsletter {
            background: #111827;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-newsletter:hover {
            background: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        [data-theme="dark"] .btn-newsletter {
            background: white;
            color: #10B981;
        }

        [data-theme="dark"] .btn-newsletter:hover {
            background: #f3f4f6;
            transform: translateY(-2px);
        }
    </style>
@endsection