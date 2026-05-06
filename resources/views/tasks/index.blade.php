<x-app-layout>
    <x-slot name="header">Task Management</x-slot>

    <div class="space-y-12">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div>
                <p class="text-slate-400 font-bold text-base mb-1">Create, track and complete your project milestones.</p>
            </div>
            <button onclick="openModal('create')" class="btn-primary h-20 px-12">
                <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                Create Task
            </button>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white p-6 rounded-[32px] shadow-xl border border-slate-100">
            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1 relative">
                    <span class="absolute inset-y-0 left-0 pl-6 flex items-center text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </span>
                    <input type="text" name="search" placeholder="Search for tasks..." value="{{ request('search') }}" class="w-full pl-16 h-16 bg-slate-50 border-transparent rounded-[20px] text-base font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>
                
                <div class="flex gap-4">
                    <select name="status" class="h-16 bg-slate-50 border-transparent rounded-[20px] text-base font-bold px-8 min-w-[200px] focus:ring-4 focus:ring-indigo-500/10" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    <button type="submit" class="h-16 px-10 bg-slate-900 text-white rounded-[20px] text-base font-black hover:bg-black transition-all shadow-xl shadow-slate-900/10">Filter</button>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-[48px] shadow-2xl border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-12 py-8 text-[11px] font-black uppercase tracking-[0.4em] text-slate-400">Task Details</th>
                            <th class="px-12 py-8 text-[11px] font-black uppercase tracking-[0.4em] text-slate-400">Status</th>
                            <th class="px-12 py-8 text-[11px] font-black uppercase tracking-[0.4em] text-slate-400">Deadline</th>
                            <th class="px-12 py-8 text-[11px] font-black uppercase tracking-[0.4em] text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50" id="taskTableBody">
                        @forelse($tasks as $task)
                            <tr class="hover:bg-slate-50/30 transition-all group" id="task-row-{{ $task->id }}">
                                <td class="px-12 py-10">
                                    <div class="flex items-center">
                                        <div class="w-14 h-14 rounded-[18px] bg-indigo-50 flex items-center justify-center mr-6 group-hover:scale-110 transition-transform">
                                            <svg class="w-7 h-7 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-xl font-black text-slate-900 mb-1">{{ $task->title }}</h4>
                                            <p class="text-sm text-slate-400 font-bold line-clamp-1">{{ $task->description ?? 'No detailed description.' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-12 py-10">
                                    <span class="inline-flex items-center px-5 py-2 rounded-full text-[12px] font-black uppercase tracking-widest {{ $task->status === 'completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                        <span class="w-2 h-2 rounded-full mr-3 {{ $task->status === 'completed' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td class="px-12 py-10">
                                    <div class="flex flex-col">
                                        <span class="text-base font-black text-slate-700">{{ $task->due_date ? $task->due_date->format('d M, Y') : '---' }}</span>
                                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest mt-1">Due Date</span>
                                    </div>
                                </td>
                                <td class="px-12 py-10 text-right space-x-3">
                                    <button onclick="openModal('edit', {{ $task->id }})" class="p-4 text-slate-400 hover:text-navy hover:bg-slate-100 rounded-[18px] transition-all">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </button>
                                    <button onclick="deleteTask({{ $task->id }})" class="p-4 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-[18px] transition-all">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-12 py-32 text-center">
                                    <div class="flex flex-col items-center opacity-30">
                                        <svg class="w-20 h-20 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                        <h3 class="text-2xl font-black uppercase tracking-widest">No active tasks</h3>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal (Premium) -->
    <div id="taskModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 py-10">
            <div class="fixed inset-0 bg-navy/80 backdrop-blur-md" onclick="closeModal()"></div>
            
            <div class="relative bg-white rounded-[48px] shadow-2xl w-full max-w-xl overflow-hidden p-12 lg:p-16">
                <div class="flex justify-between items-center mb-12">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter font-outfit uppercase" id="modalTitle">Task Details</h3>
                    <button onclick="closeModal()" class="text-slate-300 hover:text-rose-600 transition-colors">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form id="taskForm" class="space-y-8">
                    <input type="hidden" id="taskId">
                    <div>
                        <label class="block text-[11px] font-black text-slate-300 uppercase tracking-[0.3em] mb-3">Task Label</label>
                        <input type="text" name="title" id="title" required class="w-full h-20 bg-slate-50 border-transparent rounded-[24px] text-lg font-black px-8 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all" placeholder="e.g. System Integration">
                    </div>
                    
                    <div>
                        <label class="block text-[11px] font-black text-slate-300 uppercase tracking-[0.3em] mb-3">Documentation</label>
                        <textarea name="description" id="description" rows="4" class="w-full bg-slate-50 border-transparent rounded-[24px] text-lg font-black p-8 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all" placeholder="Enter task specifications..."></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[11px] font-black text-slate-300 uppercase tracking-[0.3em] mb-3">Current Status</label>
                            <select name="status" id="status" class="w-full h-20 bg-slate-50 border-transparent rounded-[24px] text-lg font-black px-8 focus:ring-4 focus:ring-indigo-500/10">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-slate-300 uppercase tracking-[0.3em] mb-3">Target Date</label>
                            <input type="date" name="due_date" id="due_date" class="w-full h-20 bg-slate-50 border-transparent rounded-[24px] text-lg font-black px-8 focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                    </div>

                    <div class="pt-10 flex gap-6">
                        <button type="button" onclick="closeModal()" class="flex-1 h-20 text-lg font-black text-slate-400 bg-slate-50 rounded-[24px] hover:bg-slate-100 transition-all">Cancel</button>
                        <button type="submit" id="saveBtn" class="flex-[2] btn-primary h-20 justify-center text-xl">
                            Deploy Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const modal = document.getElementById('taskModal');
        const taskForm = document.getElementById('taskForm');
        const modalTitle = document.getElementById('modalTitle');
        const taskIdInput = document.getElementById('taskId');

        async function openModal(mode, id = null) {
            taskForm.reset();
            taskIdInput.value = '';
            if (mode === 'edit' && id) {
                modalTitle.textContent = 'Modify Task';
                try {
                    const res = await ajaxFetch(`/tasks/${id}/edit`);
                    const task = await res.json();
                    taskIdInput.value = task.id;
                    document.getElementById('title').value = task.title;
                    document.getElementById('description').value = task.description || '';
                    document.getElementById('status').value = task.status;
                    if (task.due_date) document.getElementById('due_date').value = task.due_date.split('T')[0];
                } catch (error) {
                    Swal.fire('Error', 'Failed to fetch task.', 'error');
                    return;
                }
            } else {
                modalTitle.textContent = 'Initialize Task';
            }
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        taskForm.onsubmit = async (e) => {
            e.preventDefault();
            const id = taskIdInput.value;
            const data = Object.fromEntries(new FormData(taskForm).entries());
            const url = id ? `/tasks/${id}` : '/tasks';
            const method = id ? 'PUT' : 'POST';
            
            try {
                const saveBtn = document.getElementById('saveBtn');
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<svg class="animate-spin h-8 w-8 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

                const res = await ajaxFetch(url, { method, body: JSON.stringify(data) });
                const result = await res.json();
                
                if (result.success) {
                    Swal.fire({ title: 'Success!', text: result.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    closeModal();
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    Swal.fire('Error', result.message || 'Error', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Failed to save.', 'error');
            } finally {
                const saveBtn = document.getElementById('saveBtn');
                saveBtn.disabled = false;
                saveBtn.textContent = 'Deploy Task';
            }
        };

        async function deleteTask(id) {
            const result = await Swal.fire({
                title: 'Terminate Task?',
                text: "This action will permanently delete the task.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#001a4e',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Yes, Terminate',
                borderRadius: '32px'
            });

            if (result.isConfirmed) {
                try {
                    const res = await ajaxFetch(`/tasks/${id}`, { method: 'DELETE' });
                    const data = await res.json();
                    if (data.success) {
                        Swal.fire({ title: 'Terminated!', text: data.message, icon: 'success', timer: 2000, showConfirmButton: false });
                        document.getElementById(`task-row-${id}`).remove();
                    }
                } catch (error) {
                    Swal.fire('Error', 'Error terminating.', 'error');
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
