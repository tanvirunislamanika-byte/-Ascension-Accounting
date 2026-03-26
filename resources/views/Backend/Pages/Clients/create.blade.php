@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')
 


<!-- client add card start -->
 <div class="px-6 w-full">
    
    <!-- Header -->
    <div class="bg-slate-900 p-2 md:px-7 text-center md:text-left">
        <h2 class="text-2xl font-bold text-white">Add New Client</h2>
        <p class="text-slate-400 mt-2 text-sm">Upload logo and add client review details.</p>
    </div>

    <!-- Form Content -->
    <div class="p-6 md:p-8">
        <form action="{{ route('admin.storeClient') }}" method="POST" enctype="multipart/form-data">
        @csrf
            <!-- Logo Upload Section -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Company Logo</label>
                <div class="relative group cursor-pointer" onclick="document.getElementById('logoInput').click()">
                    <input type="file" name="logo" id="logoInput" accept="image/*" class="hidden" onchange="previewImage(event)">
                    
                    <!-- Drop Zone / Preview Container -->
                    <div id="dropZone" class="border-2 border-dashed border-slate-300 rounded-xl p-6 flex flex-col items-center justify-center bg-slate-50 group-hover:bg-slate-100 group-hover:border-slate-400 transition-all duration-300">
                        
                        <!-- Default State Icon -->
                        <div id="uploadPlaceholder" class="flex flex-col items-center text-center">
                            <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mb-3 text-slate-400 group-hover:text-slate-600 group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-600">Click to upload logo</p>
                            <p class="text-xs text-slate-400 mt-1">PNG, JPG up to 2MB</p>
                        </div>

                        <!-- Preview Image (Hidden by default) -->
                        <img id="imagePreview" src="" alt="Logo Preview" class="hidden max-h-32 object-contain rounded-lg transition-opacity duration-300">
                    </div>
                </div>
            </div>

            <!-- Company Name -->
            <div class="mb-5">
                <label for="companyName" class="block text-sm font-semibold text-slate-700 mb-2">Company Name</label>
                <div class="relative">
                    <i data-lucide="building-2" class="absolute left-3 top-3.5 w-5 h-5 text-slate-400"></i>
                    <input type="text" name="name" id="companyName" placeholder="e.g. Coast Bangladesh Limited" 
                        class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all shadow-sm bg-slate-50/50 focus:bg-white">
                </div>
            </div>

            <!-- Opinion / Review -->
            <div class="mb-8">
                <label for="opinion" class="block text-sm font-semibold text-slate-700 mb-2">Client Opinion / Review</label>
                <div class="relative">
                    <textarea name="opinion" id="opinion" rows="4" placeholder="Share what the client said about the service..." 
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all shadow-sm bg-slate-50/50 focus:bg-white resize-none"></textarea>
                    <div class="absolute bottom-3 right-3 text-xs text-slate-400 font-medium">
                        Min 10 chars
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-4">
                <button type="button" onclick="window.history.back()" class="flex-1 px-4 py-3 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-50 transition-colors">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-3 rounded-lg bg-[var(--primary-color)] text-white font-bold shadow-md hover:bg-green-700 hover:shadow-lg transform active:scale-95 transition-all flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Save Client
                </button>
            </div>

        </form>
    </div>
</div>
    
    

@endsection
<!-- for clients edit and view card start -->

  <!-- Tailwind CSS (via CDN) -->
<script src="https://cdn.tailwindcss.com"></script>
    
<script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Function to handle image preview
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

      
</script>  

@push('script')
@endpush