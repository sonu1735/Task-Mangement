<nav class="bg-white border-b border-slate-100 h-28 flex items-center justify-between px-6 md:px-12 sticky top-0 z-30 shadow-sm">
    <div class="flex items-center space-x-6">
        <!-- Mobile Toggle -->
        <button @click="sidebarOpen = true" class="lg:hidden p-3 text-slate-500 hover:bg-slate-50 rounded-2xl transition-all">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
        
        <h2 class="text-sm font-black text-slate-300 hidden lg:block tracking-[0.4em] uppercase">Control Panel</h2>
    </div>

    <div class="flex items-center space-x-8">
        <!-- User Profile Dropdown -->
        <div class="flex items-center space-x-4 p-2 bg-slate-50 rounded-[24px] pr-6 border border-slate-100">
            <div class="w-16 h-16 rounded-[20px] bg-navy flex items-center justify-center text-white font-black shadow-xl shadow-navy/20 font-outfit text-2xl border-4 border-white">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex flex-col items-start leading-tight">
                <span class="text-base font-black text-slate-900">{{ Auth::user()->name }}</span>
                <span class="text-[11px] font-bold text-indigo-500 uppercase tracking-widest">{{ Auth::user()->role ?? 'USER' }}</span>
            </div>
        </div>
    </div>
</nav>
