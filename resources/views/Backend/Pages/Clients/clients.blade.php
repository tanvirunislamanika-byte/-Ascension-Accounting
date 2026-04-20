
@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Hide scrollbar for textarea but allow scroll */
        textarea::-webkit-scrollbar {
            width: 8px;
        }
        textarea::-webkit-scrollbar-track {
            background: #f1f5f9; 
        }
        textarea::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        textarea::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
    </style>

<!-- clients card start -->
 <div class="px-6 w-full">
    <div class="mb-8">
        <div class="flex">
           
            <div class="px-6 w-full">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Manage Clients</h1>
                    <a href="{{ route('admin.clients.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">+ Add New Client</a>
                </div>
            </div>
        </div>

    <div class="space-y-4">
        @forelse($clients as $client)
        
            <!-- Client Card Wrapper (Details Tag for Toggle) -->
            <details class="group bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden open:shadow-lg open:border-amber-500/30">
                
                <!-- Summary: The Visible Row -->
                <summary class="list-none flex flex-col md:flex-row items-start md:items-center gap-6 p-6 cursor-pointer select-none">
                    
                    <!-- Icon Arrow (Rotates on open) -->   

                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <img src="{{ \App\Support\Media::url($client->logo) }}" alt="{{ $client->name }}" class="w-auto h-[100px] object-contain rounded-lg border border-slate-100 bg-white p-2">
                    </div>

                    <!-- Name & Opinion -->
                    <div class="flex-grow space-y-2">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-slate-900 transition-colors">
                            {{ $client->name }}
                        </h3>
                        <p class="text-slate-500 line-clamp-2">
                            "{{ $client->opinion }}"
                        </p>
                    </div>

                    <!-- Action Label -->
                    <div class="flex-shrink-0 text-sm font-semibold text-slate-400 group-open:hidden md:block">
                        Click to Edit
                    </div>
                    
                    <!-- Mobile Expand Indicator -->
                    <div class="md:hidden w-full flex justify-center pt-2">
                        <i data-lucide="chevron-down" class="w-6 h-6 text-slate-400 group-open:rotate-180 transition-transform duration-300"></i>
                    </div>

                </summary>

                <!-- Form: Hidden by default, visible when opened -->
                <div class="border-t border-slate-100 bg-slate-50/50 p-6 md:p-8">
                    <!-- Direct Route Hit via Action Attribute -->
                    <form action="{{ route('admin.clientsUpdate', $client->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        @csrf

                        <!-- 1. Logo Upload -->
                        <div class="md:col-span-3 flex flex-col gap-2">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Update Logo</label>
                                <span class="text-xs text-slate-500">Choose new file</span>
                                <input type="file" name="logo" class="cursor-pointer">
                            <p class="text-[10px] text-slate-400">Leave empty to keep current.</p>
                        </div>

                        <!-- 2. Text Inputs -->
                        <div class="md:col-span-9 space-y-5">
                            
                            <!-- Name Input -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Company Name</label>
                                <input type="text" name="name" value="{{ $client->name }}" 
                                class="w-full px-2 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 bg-white transition-all shadow-sm">
                            </div>

                            <!-- Opinion Textarea -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Client Opinion</label>
                                <textarea name="opinion" rows="3" class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 bg-white transition-all shadow-sm resize-none">{{ $client->opinion }}</textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end pt-2">
                                <button type="submit" class="inline-flex items-center gap-2 bg-slate-900 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-slate-800 transition-all hover:shadow-lg active:scale-95">
                                    <i data-lucide="save" class="w-4 h-4"></i>
                                    Update Client
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </details>

        @empty
            <div class="text-center py-16 bg-white rounded-xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-lg">No clients found.</p>
            </div>
        @endforelse
    </div>
</div>
<!-- clients card end-->



@endsection
<!-- for clients edit and view card start -->
 <script>
     // Initialize Icons
    lucide.createIcons();

    // Toggle between Edit and View Mode
    function toggleEditMode(id) {
        // Get Elements
        const viewImg = document.getElementById('view-img-' + id);
        const editImg = document.getElementById('edit-img-' + id);
        
        const viewName = document.getElementById('view-name-' + id);
        const editName = document.getElementById('edit-name-' + id);
        
        const viewOpinion = document.getElementById('view-opinion-' + id);
        const editOpinion = document.getElementById('edit-opinion-' + id);
        
        const btnEdit = document.getElementById('btn-edit-' + id);
        const btnSave = document.getElementById('btn-save-' + id);
        const btnCancel = document.getElementById('btn-cancel-' + id);

        // Check if currently in edit mode (Save button is hidden)
        const isEditing = btnSave.classList.contains('hidden');

        if (isEditing) {
            // Switch to EDIT MODE
            viewImg.classList.add('hidden');
            editImg.classList.remove('hidden');

            viewName.classList.add('hidden');
            editName.classList.remove('hidden');

            viewOpinion.classList.add('hidden');
            editOpinion.classList.remove('hidden');

            btnEdit.classList.add('hidden');
            btnSave.classList.remove('hidden');
            btnCancel.classList.remove('hidden');
        } else {
            // Switch back to VIEW MODE
            viewImg.classList.remove('hidden');
            editImg.classList.add('hidden');

            viewName.classList.remove('hidden');
            editName.classList.add('hidden');

            viewOpinion.classList.remove('hidden');
            editOpinion.classList.add('hidden');

            btnEdit.classList.remove('hidden');
            btnSave.classList.add('hidden');
            btnCancel.classList.add('hidden');
        }
    }
 </script>
<!-- for clients edit and view card end -->


 <!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>


@push('script')
@endpush
