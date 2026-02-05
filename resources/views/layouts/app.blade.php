<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FreshFoodTastic - Fresh & Organic Food Market</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #10B981;
            --primary-dark: #059669;
            --accent: #F59E0B;
            --bg-light: #F9FAFB;
            --bg-white: #FFFFFF;
            --text-dark: #111827;
            --text-muted: #6B7280;
            --glass: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.3);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        [data-theme="dark"] {
            --bg-light: #0F172A;
            --bg-white: #1E293B;
            --text-dark: #F9FAFB;
            --text-muted: #94A3B8;
            --glass: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            transition: background-color 0.3s ease, color 0.3s ease;
            line-height: 1.5;
        }

        h1,
        h2,
        h3,
        h4,
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Navbar */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            height: 80px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .brand-logo {
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
            gap: 4px;
        }

        .brand-logo .fresh {
            color: var(--primary);
        }

        .brand-logo .food {
            color: var(--text-dark);
        }

        .brand-logo .tastic {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--text-dark);
            opacity: 0.8;
            transition: all 0.2s ease;
        }

        .nav-links a:hover {
            opacity: 1;
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .cart-btn {
            position: relative;
            padding: 0.5rem;
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent);
            color: white;
            font-size: 0.7rem;
            font-weight: bold;
            height: 18px;
            width: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--bg-white);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.39);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45);
        }

        .btn-accent {
            background: var(--accent);
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Footer */
        footer {
            background: var(--bg-white);
            padding: 4rem 0 2rem;
            margin-top: 4rem;
            border-top: 1px solid var(--glass-border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-logo {
            margin-bottom: 1.5rem;
        }

        .footer-col h4 {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .footer-col ul li {
            margin-bottom: 0.75rem;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .footer-col ul li:hover {
            opacity: 1;
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid var(--glass-border);
            text-align: center;
            opacity: 0.6;
            font-size: 0.9rem;
        }

        /* Dropdown */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: var(--bg-white);
            min-width: 160px;
            box-shadow: var(--shadow-lg);
            border-radius: 12px;
            padding: 0.5rem 0;
            z-index: 1000;
            top: 100%;
            margin-top: 0.5rem;
            border: 1px solid var(--glass-border);
            overflow: hidden;
        }

        .dropdown-content a {
            color: var(--text-dark);
            padding: 0.75rem 1rem;
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
            opacity: 0.8;
            transition: all 0.2s;
        }

        .dropdown-content a:hover {
            background-color: var(--bg-light);
            color: var(--primary);
            opacity: 1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
            animation: fadeIn 0.2s ease;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease forwards;
        }

        /* Custom Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
        }

        .pagination-container .page-link {
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            background: var(--bg-white);
            border: 1px solid var(--glass-border);
            color: var(--text-dark);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pagination-container .page-link:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .pagination-container .active .page-link {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .pagination-container .disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            nav {
                height: 70px;
            }
        }
    </style>
    @yield('styles')
</head>

<body>
    <nav id="navbar">
        <div class="container nav-content">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="fresh">Fresh</span><span class="food">Food</span><span class="tastic">Tastic</span>
            </a>
            </a>

            <div style="display: flex; align-items: center; gap: 2.5rem;">
                <ul class="nav-links" style="display: flex; gap: 2rem; list-style: none;">
                    <li><a href="{{ route('home') }}" style="font-weight: 600;">{{ __('messages.home') }}</a></li>
                    <li><a href="{{ route('products.index') }}"
                            style="font-weight: 600;">{{ __('messages.market') }}</a></li>
                    <li class="dropdown">
                        <a href="#" style="font-weight: 600; display: flex; align-items: center; gap: 0.25rem;">
                            {{ __('messages.categories') }}
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </a>
                        <div class="dropdown-content">
                            @foreach(\App\Models\Category::all() as $cat)
                                <a href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a>
                            @endforeach
                        </div>
                    </li>
                </ul>

                <div class="search-compact" style="position: relative;">
                    <form action="{{ route('products.index') }}" method="GET">
                        <input type="text" name="search" placeholder="{{ __('messages.search_placeholder') }}"
                            value="{{ request('search') }}"
                            style="width: 200px; padding: 0.5rem 1rem 0.5rem 2.2rem; border-radius: 10px; border: 1px solid var(--glass-border); background: var(--bg-light); outline: none; transition: all 0.3s; font-size: 0.85rem;">
                        <svg style="position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%); opacity: 0.5;"
                            width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </form>
                </div>
            </div>

            <div class="nav-actions" style="display: flex; align-items: center; gap: 1.25rem;">
                <!-- Language Switcher -->
                <div class="dropdown">
                    <button class="btn"
                        style="padding: 0.5rem; background: var(--bg-light); border-radius: 10px; color: var(--text-dark); display: flex; align-items: center; gap: 0.4rem; font-size: 0.9rem; font-weight: 600; border: 1px solid var(--glass-border);">
                        @if(app()->getLocale() == 'en') 🇬🇧 <span style="font-size: 0.75rem;">EN</span> @else 🇧🇪
                        <span style="font-size: 0.75rem;">FR</span> @endif
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div class="dropdown-content" style="min-width: 100px;">
                        <a href="{{ route('locale.switch', 'en') }}"
                            style="display: flex; align-items: center; gap: 0.5rem;">🇬🇧 English</a>
                        <a href="{{ route('locale.switch', 'fr') }}"
                            style="display: flex; align-items: center; gap: 0.5rem;">🇧🇪 Français</a>
                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="cart-btn"
                    style="position: relative; padding: 0.5rem; background: var(--bg-light); border-radius: 10px; border: 1px solid var(--glass-border);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                    @php $cartCount = count(session('cart', [])); @endphp
                    @if($cartCount > 0)
                        <span class="cart-count"
                            style="top: -5px; right: -5px; min-width: 18px; height: 18px; font-size: 0.7rem;">{{ $cartCount }}</span>
                    @endif
                </a>

                <button id="theme-toggle" class="btn"
                    style="padding: 0.5rem; background: var(--bg-light); border-radius: 10px; border: 1px solid var(--glass-border); color: var(--text-dark);">
                    <svg id="sun-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="12" cy="12" r="5" />
                        <line x1="12" y1="1" x2="12" y2="3" />
                        <line x1="12" y1="21" x2="12" y2="23" />
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                        <line x1="1" y1="12" x2="3" y2="12" />
                        <line x1="21" y1="12" x2="23" y2="12" />
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
                    </svg>
                </button>

                @auth
                    <div class="dropdown">
                        <button class="btn"
                            style="padding: 0.5rem 1rem; background: rgba(16, 185, 129, 0.1); color: var(--primary); border-radius: 10px; font-weight: 700; font-size: 0.85rem; border: 1px solid rgba(16, 185, 129, 0.2);">
                            {{ Auth::user()->name }}
                        </button>
                        <div class="dropdown-content">
                            <a href="{{ route('profile') }}">My Profile</a>
                            <a href="#">Order History</a>
                            <div style="border-top: 1px solid var(--bg-light); margin: 0.25rem 0;"></div>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 0;">
                                @csrf
                                <button type="submit"
                                    style="width: 100%; text-align: left; padding: 0.75rem 1rem; background: none; border: none; font: inherit; cursor: pointer; color: #EF4444; font-weight: 600;">{{ __('messages.logout') }}</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary"
                        style="padding: 0.6rem 1.25rem; border-radius: 10px; font-size: 0.85rem; font-weight: 700;">{{ __('messages.login') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container" style="margin-top: 2rem;">
                <div class="animate-fade-in"
                    style="background: rgba(16, 185, 129, 0.1); color: var(--primary); padding: 1rem 1.5rem; border-radius: 12px; border: 1px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <span style="font-weight: 600;">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()"
                        style="background: none; border: none; color: inherit; cursor: pointer; opacity: 0.5;">×</button>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col" style="grid-column: span 2;">
                    <a href="{{ route('home') }}" class="brand-logo footer-logo" style="margin-bottom: 1.5rem;">
                        <span class="fresh">Fresh</span><span class="food">Food</span><span class="tastic">Tastic</span>
                    </a>
                    <p style="opacity: 0.7; max-width: 300px; margin-bottom: 1.5rem;">
                        Bringing the freshest organic food straight from local farms to your doorstep. Healthy living
                        made easy.
                    </p>
                    <div class="social-links" style="display: flex; gap: 1rem;">
                        <!-- Social Icons -->
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Categories</h4>
                    <ul>
                        @foreach(\App\Models\Category::all() as $cat)
                            <li><a href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Farmers</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} FreshFoodTastic Market. Built with ❤️ for healthy living.
            </div>
        </div>
    </footer>

    <script>
        // Dark Mode Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;

        if (localStorage.getItem('theme') === 'dark') {
            body.setAttribute('data-theme', 'dark');
        }

        themeToggle.addEventListener('click', () => {
            if (body.getAttribute('data-theme') === 'dark') {
                body.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
            } else {
                body.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            }
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.style.height = '70px';
                nav.style.boxShadow = 'var(--shadow)';
            } else {
                nav.style.height = '80px';
                nav.style.boxShadow = 'none';
            }
        });
    </script>
    @yield('scripts')
</body>

</html>