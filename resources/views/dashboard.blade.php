<x-app-layout>
    <x-slot name="header">System Overview</x-slot>

    <div class="space-y-12">
        <!-- Stats Grid (MATCHING IMAGE EXACTLY) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Card 1: Navy -->
            <div class="stat-card bg-navy">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mb-6 shadow-2xl">
                    <svg class="w-10 h-10 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <p class="text-[11px] font-black tracking-[0.4em] opacity-60 uppercase mb-2">Total Tasks</p>
                <h3 class="text-6xl font-black font-outfit tracking-tighter">{{ Auth::user()->tasks()->count() }}</h3>
            </div>

            <!-- Card 2: Indigo -->
            <div class="stat-card bg-indigo-500">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mb-6 shadow-2xl">
                    <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <p class="text-[11px] font-black tracking-[0.4em] opacity-60 uppercase mb-2">Pending</p>
                <h3 class="text-6xl font-black font-outfit tracking-tighter">{{ Auth::user()->tasks()->where('status', 'pending')->count() }}</h3>
            </div>

            <!-- Card 3: Deep Blue -->
            <div class="stat-card bg-[#2d2a84]">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mb-6 shadow-2xl">
                    <svg class="w-10 h-10 text-[#2d2a84]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                </div>
                <p class="text-[11px] font-black tracking-[0.4em] opacity-60 uppercase mb-2">Completed</p>
                <h3 class="text-6xl font-black font-outfit tracking-tighter">{{ Auth::user()->tasks()->where('status', 'completed')->count() }}</h3>
            </div>

            <!-- Card 4: Black -->
            <div class="stat-card bg-slate-900">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mb-6 shadow-2xl">
                    <svg class="w-10 h-10 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                </div>
                <p class="text-[11px] font-black tracking-[0.4em] opacity-60 uppercase mb-2">Documents</p>
                <h3 class="text-6xl font-black font-outfit tracking-tighter">{{ Auth::user()->documents()->count() ?? 0 }}</h3>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white p-12 lg:p-20 rounded-[48px] shadow-2xl border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="max-w-xl">
                <h4 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tighter mb-4 font-outfit uppercase">Welcome, {{ Auth::user()->name }}</h4>
                <p class="text-lg text-slate-400 font-bold leading-relaxed">Manage your project ecosystem with our state-of-the-art terminal. Track tasks, manage files, and boost your productivity.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-6 shrink-0 w-full md:w-auto">
                <a href="{{ route('tasks.index') }}" class="btn-primary h-20 justify-center">
                    <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                    New Task
                </a>
                <a href="{{ route('documents.index') }}" class="h-20 px-10 bg-white border-4 border-navy text-navy rounded-2xl font-black flex items-center justify-center hover:bg-slate-50 transition-all shadow-2xl shadow-navy/10">
                    <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    Files
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
