@extends('layouts.app')

@section('content')
    <section style="padding: 8rem 0; text-align: center;">
        <div class="container">
            <div class="animate-fade-in"
                style="background: var(--bg-white); padding: 5rem; border-radius: 40px; border: 1px solid var(--glass-border); max-width: 600px; margin: 0 auto; box-shadow: var(--shadow-lg);">
                <div
                    style="width: 100px; height: 100px; background: rgba(16, 185, 129, 0.1); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2.5rem;">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>

                <h1 style="font-size: 3rem; font-weight: 800; margin-bottom: 1.5rem;">
                    {{ __('messages.order_confirmed') }}
                </h1>
                <p style="font-size: 1.2rem; opacity: 0.6; margin-bottom: 3rem; line-height: 1.6;">
                    {{ __('messages.success_desc') }}
                </p>

                <div style="display: flex; flex-direction: column; gap: 1rem; align-items: center;">
                    <div style="display: flex; gap: 1rem; justify-content: center;">
                        <a href="{{ route('home') }}" class="btn btn-primary"
                            style="padding: 1rem 2.5rem;">{{ __('messages.back_home') }}</a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline"
                            style="padding: 1rem 2.5rem;">{{ __('messages.continue_shopping') }}</a>
                    </div>
                    <a href="{{ route('invoice.download') }}"
                        style="color: var(--primary); font-weight: 600; text-decoration: underline; font-size: 0.9rem;">
                        Download PDF Invoice
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection