@extends('layouts.app')

@section('content')
    <section style="padding: 6rem 0;">
        <div class="container" style="max-width: 500px;">
            <div
                style="background: var(--bg-white); padding: 3rem; border-radius: 30px; border: 1px solid var(--glass-border); box-shadow: var(--shadow-lg);">
                <div style="text-align: center; margin-bottom: 2.5rem;">
                    <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">Join FreshFoodTastic</h1>
                    <p style="opacity: 0.6;">Create your account for fresh delivery</p>
                </div>

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            style="width: 100%; padding: 0.8rem 1.2rem; border-radius: 12px; border: 1px solid var(--glass-border); background: var(--bg-light); outline: none;"
                            required autofocus>
                        @error('name')
                            <span
                                style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            style="width: 100%; padding: 0.8rem 1.2rem; border-radius: 12px; border: 1px solid var(--glass-border); background: var(--bg-light); outline: none;"
                            required>
                        @error('email')
                            <span
                                style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password</label>
                        <input type="password" name="password"
                            style="width: 100%; padding: 0.8rem 1.2rem; border-radius: 12px; border: 1px solid var(--glass-border); background: var(--bg-light); outline: none;"
                            required>
                        @error('password')
                            <span
                                style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            style="width: 100%; padding: 0.8rem 1.2rem; border-radius: 12px; border: 1px solid var(--glass-border); background: var(--bg-light); outline: none;"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary"
                        style="width: 100%; padding: 1rem; justify-content: center; font-size: 1.1rem; margin-bottom: 1.5rem;">
                        Create Account
                    </button>

                    <div style="text-align: center; font-size: 0.95rem; opacity: 0.6;">
                        Already have an account? <a href="{{ route('login') }}"
                            style="color: var(--primary); font-weight: 700;">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection