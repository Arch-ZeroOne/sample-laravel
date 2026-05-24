<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Babo Parking') }}</title>

    <!-- Tailwind CSS CDN (v3) for simplicity – you can replace with your own compiled assets -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="antialiased">
    <div
        class="relative min-h-screen flex flex-col items-center justify-center selection:bg-indigo-100 selection:text-indigo-900">
        <!-- Simple header with login/register -->
        <div class="absolute top-0 right-0 p-6">
            @if (Route::has('login'))
                <nav class="flex gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 bg-white/60 hover:bg-white transition shadow-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-white/60 transition">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>

        <!-- Main content -->
        <div class="max-w-5xl mx-auto px-6 py-24 text-center">
            <!-- Logo / Brand -->
            <div class="flex justify-center mb-6">
                <div class="p-3 bg-indigo-100 rounded-full shadow-md">
                    <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900 mb-4">
                Babao Parking
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-8">
                Smart, secure, and seamless parking management for modern facilities.
                Track vehicles, manage slots, handle payments – all in one place.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                @guest
                    <a href="{{ route('login') }}"
                        class="px-8 py-3 rounded-lg text-base font-semibold text-indigo-700 bg-white shadow-md hover:shadow-lg transition card-hover">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-8 py-3 rounded-lg text-base font-semibold text-white bg-indigo-600 shadow-md hover:bg-indigo-700 transition card-hover">
                        Get Started
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="px-8 py-3 rounded-lg text-base font-semibold text-white bg-indigo-600 shadow-md hover:bg-indigo-700 transition card-hover">
                        Go to Dashboard
                    </a>
                @endguest
            </div>

            <!-- Features section (optional) -->
            <div class="mt-24 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white/60 backdrop-blur-sm rounded-2xl p-6 shadow-sm card-hover">
                    <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Vehicle Management</h3>
                    <p class="text-gray-500 text-sm mt-2">Register vehicles, assign types, and track entry/exit history.
                    </p>
                </div>

                <div class="bg-white/60 backdrop-blur-sm rounded-2xl p-6 shadow-sm card-hover">
                    <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Slot Management</h3>
                    <p class="text-gray-500 text-sm mt-2">Real‑time availability, type‑based allocation, and maintenance
                        control.</p>
                </div>

                <div class="bg-white/60 backdrop-blur-sm rounded-2xl p-6 shadow-sm card-hover">
                    <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Easy Payments</h3>
                    <p class="text-gray-500 text-sm mt-2">Cash, card, GCash – secure and trackable payment processing.
                    </p>
                </div>
            </div>
        </div>

        <!-- Simple footer -->
        <footer class="absolute bottom-0 text-center py-6 text-sm text-gray-400 w-full">
            &copy; {{ date('Y') }} Babo Parking. All rights reserved.
        </footer>
    </div>
</body>

</html>
