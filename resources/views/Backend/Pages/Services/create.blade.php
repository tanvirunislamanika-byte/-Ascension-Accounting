
@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')

   


    <!-- Form Container -->
    <div class="px-6 w-full">
        <div class="w-full bg-white rounded-2xl shadow-2xl overflow-hidden p-6 md:p-10">
            
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Service</h2>
            <p class="text-gray-500 mb-8">Fill in the details below to add a new service.</p>

            <form  
      class="space-y-6"
      method="POST"
      action="{{ route('admin.services.store') }}"
      enctype="multipart/form-data">
    @csrf
                
                <!-- Logo Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Service Logo</label>
                    <label class="relative flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition group overflow-hidden">
                        
                        <!-- Default Upload Icon (Visible when no image) -->
                        <div id="uploadPlaceholder" class="flex flex-col items-center justify-center">
                            <svg class="w-8 h-8 mb-2 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm text-gray-500 group-hover:text-indigo-500"><span class="font-semibold">Click to upload</span> or drag</p>
                        </div>

                        <!-- Image Preview (Hidden by default) -->
                        <!-- 'object-contain' ensures the whole image is visible; 'p-2' adds a little padding -->
                        <img id="logoPreview" class="absolute inset-0 w-full h-full object-contain p-2 hidden" src="#" alt="Logo Preview">
                        
                        <input id="logoInput"  name="logo" type="file" class="hidden" accept="image/*" />
                    </label>
                </div>

                <!-- Service Name -->
                <div>
                    <label for="serviceName" class="block text-sm font-medium text-gray-700 mb-2">Service Name</label>
                    <input type="text" id="serviceName" name="service_name" placeholder="e.g. Web Development" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" required>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3" placeholder="Briefly describe the service..."
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-none"></textarea>
                </div>

                <!-- Link -->
                <div>
                    <label for="link" class="block text-sm font-medium text-gray-700 mb-2">Link</label>
                    <input type="url" id="link" name="link" placeholder="https://example.com"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-3 px-6 bg-indigo-600 text-white font-semibold rounded-xl shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200 transform hover:scale-[1.01]">
                    Save Service
                </button>
            </form>
        </div>
    </div>

    <!-- JavaScript for Image Preview -->
    <script>
        const logoInput = document.getElementById('logoInput');
        const logoPreview = document.getElementById('logoPreview');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const serviceForm = document.getElementById('serviceForm');

        // 1. Logo Preview Logic
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate that the file is an image
                if (!file.type.startsWith('image/')) {
                    alert("Please select an image file.");
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    // Set the image source
                    logoPreview.src = e.target.result;
                    
                    // Show the image, hide the icon
                    logoPreview.classList.remove('hidden');
                    uploadPlaceholder.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // 2. Form Submit Handler
        serviceForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Service created successfully!');
        });
    </script>

@endsection
<!-- for clients edit and view card start -->

    

@push('script')
@endpush