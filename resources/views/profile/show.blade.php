@extends('layouts.app')

@section('content')
    <section style="padding: 6rem 0;">
        <div class="container" style="max-width: 800px;">
            <div
                style="background: var(--bg-white); border-radius: 30px; box-shadow: var(--shadow-lg); border: 1px solid var(--glass-border); overflow: hidden;">
                <div style="background: var(--primary); padding: 4rem; text-align: center; color: white;">
                    <div
                        style="width: 100px; height: 100px; background: white; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem; font-weight: 800;">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">{{ Auth::user()->name }}</h1>
                    <p style="opacity: 0.8;">{{ Auth::user()->email }}</p>
                </div>

                <div style="padding: 3rem;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div
                            style="background: var(--bg-light); padding: 2rem; border-radius: 20px; border: 1px solid var(--glass-border);">
                            <h3
                                style="margin-bottom: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                Account Info
                            </h3>
                            <div style="display: flex; flex-direction: column; gap: 1rem;">
                                <div>
                                    <label
                                        style="display: block; font-size: 0.8rem; opacity: 0.6; margin-bottom: 0.25rem;">Full
                                        Name</label>
                                    <p style="font-weight: 600;">{{ Auth::user()->name }}</p>
                                </div>
                                <div>
                                    <label
                                        style="display: block; font-size: 0.8rem; opacity: 0.6; margin-bottom: 0.25rem;">Email
                                        Address</label>
                                    <p style="font-weight: 600;">{{ Auth::user()->email }}</p>
                                </div>
                                <div>
                                    <label
                                        style="display: block; font-size: 0.8rem; opacity: 0.6; margin-bottom: 0.25rem;">Joined
                                        On</label>
                                    <p style="font-weight: 600;">{{ Auth::user()->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div
                            style="background: var(--bg-light); padding: 2rem; border-radius: 20px; border: 1px solid var(--glass-border);">
                            <h3
                                style="margin-bottom: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                                Order Stats
                            </h3>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div
                                    style="background: var(--bg-white); padding: 1.5rem; border-radius: 15px; text-align: center;">
                                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">0</div>
                                    <div style="font-size: 0.8rem; opacity: 0.6;">Total Orders</div>
                                </div>
                                <div
                                    style="background: var(--bg-white); padding: 1.5rem; border-radius: 15px; text-align: center;">
                                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">0€</div>
                                    <div style="font-size: 0.8rem; opacity: 0.6;">Total Spent</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 3rem; text-align: center;">
                        <a href="#" class="btn btn-outline" style="padding: 0.8rem 2rem;">Edit My Information</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection