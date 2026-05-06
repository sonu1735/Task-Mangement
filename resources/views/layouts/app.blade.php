<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Inter:wght@100..900&display=swap" rel="stylesheet">

        <!-- Tailwind CDN (Guaranteeing UI works perfectly) -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            navy: {
                                DEFAULT: '#001a4e',
                                light: '#1e3a8a',
                                dark: '#000c24',
                            }
                        },
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                            outfit: ['Outfit', 'sans-serif'],
                        }
                    }
                }
            }
        </script>

        <style type="text/tailwindcss">
            @layer base {
                body { @apply bg-slate-50 text-slate-900; }
            }
            @layer components {
                .sidebar-link {
                    @apply flex items-center px-8 py-4 text-sm font-bold transition-all duration-200 border-r-4 border-transparent text-white/60 hover:bg-white/5 hover:text-white;
                }
                .sidebar-link.active {
                    @apply bg-navy-light text-white border-white;
                }
                .stat-card {
                    @apply p-10 rounded-[32px] shadow-2xl flex flex-col items-center justify-center text-white transition-all hover:scale-[1.02];
                }
                .btn-primary {
                    @apply bg-navy text-white px-10 py-5 rounded-2xl font-black shadow-2xl transition-all hover:bg-navy-light hover:-translate-y-1 flex items-center;
                }
            }
        </style>

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen overflow-x-hidden">
            <!-- Sidebar -->
            <aside 
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 w-72 bg-navy shadow-2xl transition-transform duration-300 lg:translate-x-0 lg:static lg:flex-shrink-0"
            >
                @include('layouts.sidebar')
            </aside>

            <!-- Overlay for mobile sidebar -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-40 lg:hidden"></div>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0">
                @include('layouts.navigation')

                <main class="p-6 md:p-12 lg:p-16">
                    @isset($header)
                        <div class="mb-12">
                            <p class="text-indigo-600 font-black uppercase tracking-[0.3em] text-[10px] mb-2">Admin Control</p>
                            <h1 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tighter font-outfit uppercase">{{ $header }}</h1>
                        </div>
                    @endisset

                    <div class="w-full">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        
        <script>
            window.ajaxFetch = async (url, options = {}) => {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                options.headers = {
                    ...options.headers,
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                };
                return fetch(url, options);
            };
        </script>
        @stack('scripts')
    </body>
</html>
