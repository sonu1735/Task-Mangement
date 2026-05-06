<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TMS | Professional Task Management</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Inter:wght@100..900&display=swap" rel="stylesheet">

        <!-- Tailwind CDN -->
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

        <style>
            .glass {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            }
            .text-gradient {
                background: linear-gradient(to right, #001a4e, #1e3a8a);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-white text-slate-900 selection:bg-navy selection:text-white">

        <!-- Navigation Header -->
        <header class="fixed top-0 left-0 right-0 z-50 glass border-b border-slate-100">
            <nav class="max-w-7xl mx-auto px-6 lg:px-12 h-24 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="text-3xl font-black tracking-tighter text-navy font-outfit uppercase">TMS</span>
                    <span class="px-3 py-1 bg-rose-100 text-rose-600 text-[10px] font-black rounded-full uppercase tracking-widest">Test Mode</span>
                </div>

                <div class="hidden md:flex items-center space-x-10 text-sm font-bold text-slate-600">
                    <!-- Links removed as requested -->
                </div>

                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-3 bg-navy text-white rounded-xl font-bold hover:bg-navy-light transition-all shadow-lg shadow-navy/20">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3 text-slate-600 font-bold hover:text-navy transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-8 py-3 bg-navy text-white rounded-xl font-bold hover:bg-navy-light transition-all shadow-lg shadow-navy/20">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <main class="pt-24">
            <section class="relative overflow-hidden pt-20 pb-32 lg:pt-32 lg:pb-48">
                <!-- Background Decoration -->
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-navy/5 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[400px] h-[400px] bg-indigo-500/5 rounded-full blur-3xl"></div>

                <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
                    <div class="max-w-3xl">
                        <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 text-indigo-600 text-xs font-black uppercase tracking-widest mb-8">
                            <span class="w-2 h-2 rounded-full bg-indigo-600 mr-2"></span>
                            Next-Gen Task Management
                        </div>
                        <h1 class="text-6xl lg:text-8xl font-black text-navy tracking-tighter leading-[0.9] mb-10 font-outfit uppercase">
                            Organize Your <br> <span class="text-gradient">Workflow</span> with <br> Precision.
                        </h1>
                        <p class="text-xl text-slate-500 font-medium leading-relaxed mb-12 max-w-2xl">
                            A professional-grade terminal for tracking tasks, managing documents, and scaling your project productivity with the power of TMS.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-6">
                            <a href="{{ route('register') }}" class="px-12 py-6 bg-navy text-white rounded-2xl font-black text-lg hover:bg-navy-light transition-all shadow-2xl shadow-navy/30 text-center">
                                Register Now
                            </a>
                            <a href="#" class="px-12 py-6 bg-white border-2 border-slate-200 text-slate-600 rounded-2xl font-black text-lg hover:border-navy hover:text-navy transition-all text-center">
                                Watch Demo
                            </a>
                        </div>

                        <div class="mt-20 flex items-center space-x-8 opacity-40 grayscale">
                            <img src="https://laravel.com/img/logotype.min.svg" alt="Laravel" class="h-8">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d5/Tailwind_CSS_Logo.svg" alt="Tailwind" class="h-6">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Grid -->
            <section class="py-32 bg-slate-50">
                <div class="max-w-7xl mx-auto px-6 lg:px-12">
                    <div class="text-center max-w-3xl mx-auto mb-24">
                        <h2 class="text-4xl lg:text-6xl font-black text-navy font-outfit uppercase tracking-tighter mb-6">Built for Professionals</h2>
                        <p class="text-lg text-slate-500 font-bold">Simple to use, yet powerful enough to manage the most complex project architectures.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                        <!-- Feature 1 -->
                        <div class="p-10 bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-all group">
                            <div class="w-16 h-16 bg-navy rounded-2xl flex items-center justify-center text-white mb-8 group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            </div>
                            <h3 class="text-2xl font-black text-navy mb-4 font-outfit uppercase">Smart Tracking</h3>
                            <p class="text-slate-500 font-bold leading-relaxed">Keep your tasks organized with professional status updates and deadline management.</p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="p-10 bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-all group">
                            <div class="w-16 h-16 bg-indigo-500 rounded-2xl flex items-center justify-center text-white mb-8 group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                            </div>
                            <h3 class="text-2xl font-black text-navy mb-4 font-outfit uppercase">File Vault</h3>
                            <p class="text-slate-500 font-bold leading-relaxed">Securely manage your project documents and assets with our professional file manager.</p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="p-10 bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-all group">
                            <div class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center text-white mb-8 group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <h3 class="text-2xl font-black text-navy mb-4 font-outfit uppercase">Agile Velocity</h3>
                            <p class="text-slate-500 font-bold leading-relaxed">A lightning-fast interface designed for high-performance teams and individual developers.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-navy pt-24 pb-12 text-white">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-16 mb-24">
                    <div class="lg:col-span-2">
                        <div class="flex items-center space-x-3 mb-8">
                            <span class="text-3xl font-black tracking-tighter font-outfit uppercase">TMS</span>
                            <span class="px-3 py-1 bg-white/10 text-white/60 text-[10px] font-black rounded-full uppercase tracking-widest">Test Mode</span>
                        </div>
                        <p class="text-lg text-white/50 font-bold max-w-sm leading-relaxed">
                            Empowering teams to reach their full potential through professional task management and organized workflows.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-[11px] font-black uppercase tracking-[0.3em] text-white/30 mb-8">Platform</h4>
                        <ul class="space-y-4 font-bold text-white/70">
                            <li><a href="#" class="hover:text-white transition-colors">Dashboard</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Task Board</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">File Manager</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-[11px] font-black uppercase tracking-[0.3em] text-white/30 mb-8">Support</h4>
                        <ul class="space-y-4 font-bold text-white/70">
                            <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
                <div class="pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-sm font-bold text-white/30 italic">© 2026 TMS. All rights reserved.</p>
                    <div class="flex items-center space-x-6 opacity-30">
                        <span class="text-xs font-black uppercase tracking-widest">Designed with Precision</span>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
