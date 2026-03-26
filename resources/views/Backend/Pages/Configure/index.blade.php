@extends('Backend.Layouts.master')
@section('title', 'Configurations')
@section('master-content')
    <div class="card">
        <div class="max-w-7xl mx-auto border black rounded-lg bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto p-4 bg-gray-600">
                <h5 class="font-bolder text-[20px] text-white">Manage Configurations</h5>
            </div>
            @if($configer)
            <form action="{{ route('admin.configer.update', $configer->id) }}" method="POST" enctype="multipart/form-data" id="founder_form" class="p-6">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Basic Information Card -->
                        <div class=" rounded-xl shadow-sm border border-gray overflow-hidden">
                            <div class=" px-6 py-4 border-b border-gray ">
                                <h3 class="text-[var(--primary-color)] font-bold text-lg">Basic Informations</h3>
                            </div>
                            <div class="p-6 space-y-5">
                                
                                <!-- Name -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-400 mb-1">Company Name</label>
                                    <input type="text" name="name" value="{{ old('name', $configer->name) }}" 
                                        class="w-full bg-transparent rounded-lg border border-gray px-4 py-2.5 " >
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-400 mb-1">Company Email</label>
                                    <input type="text" name="email" value="{{ old('email', $configer->contact_email) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 " >
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- App Password -->
                                <div>
                                    <label for="app_password" class="block text-sm font-medium text-gray-400 mb-1">App Password</label>
                                    <input type="text" name="app_password" value="{{ old('app_password', $configer->app_password) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 " >
                                    @error('app_password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>


                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-400 mb-1">Company Phone</label>
                                    <input type="text" name="phone" value="{{ old('phone', $configer->contact_num) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 " >
                                    @error('phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Address -->
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-400 mb-1">Company Address</label>
                                    <textarea name="address" rows="3" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 ">{{ old('address', $configer->address) }}</textarea>
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Video -->
                                <div>
                                    <label for="video" class="block text-sm font-medium text-gray-400 mb-1">Promo Video</label>
                                    <p class="text-xs text-gray-500 mb-2">For auto play paste it last in the video url: <code class="bg-gray-100 px-1 rounded">autoplay=1&mute=1</code></p>
                                    <input type="text" name="video" value="{{ old('video', $configer->video) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 " >
                                    @error('video')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <!-- Image Gallery Card -->
                        <div class=" rounded-xl shadow-sm border border-gray overflow-hidden">
                            <div class=" px-6 py-4 border-b border-gray ">
                                <h3 class="text-[var(--primary-color)] font-bold text-lg">Image Gallery</h3>
                            </div>
                            <div class="p-6 flex flex-wrap gap-8">
                                
                                <!-- Logo 1 -->
                                <div class="relative w-[150px] h-auto border border-gray rounded-lg p-1 group">
                                    <img id="ImagePreview" class="w-full h-full object-contain" src="{{ asset($configer->logo ? $configer->logo : 'img-preview.png') }}" alt="Logo 1">
                                    <!-- Hover Overlay -->
                                    <div class="absolute inset-0 bg-black/60 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer">
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <i class="text-white fa-solid fa-pen-to-square text-3xl"></i>
                                        </div>
                                        <input type="file" name="logo" id="image" 
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    </div>
                                </div>

                                <!-- Logo 2 -->
                                <div class="relative w-[150px] h-auto border border-gray rounded-lg p-1 group">
                                    <img id="ImagePreview_two" class="w-full h-full object-contain" src="{{ asset($configer->logo_two ? $configer->logo_two : 'img-preview.png') }}" alt="Logo 2">
                                    <!-- Hover Overlay -->
                                    <div class="absolute inset-0 bg-black/60 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer">
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <i class="text-white fa-solid fa-pen-to-square text-3xl"></i>
                                        </div>
                                        <input type="file" name="logo_two" id="image_two" 
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Social Media Card -->
                        <div class=" rounded-xl shadow-sm border border-gray overflow-hidden">
                            <div class=" px-6 py-4 border-b border-gray ">
                                <h3 class="text-[var(--primary-color)] font-bold text-lg">Social Media</h3>
                            </div>
                            <div class="p-6 space-y-5">
                                
                                <div>
                                    <label for="facebook" class="block text-sm font-medium text-gray-400 mb-1">Facebook</label>
                                    <input type="text" name="facebook" value="{{ old('facebook', $configer->facebook) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 ">
                                    @error('facebook')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="twitter" class="block text-sm font-medium text-gray-400 mb-1">Twitter</label>
                                    <input type="text" name="twitter" value="{{ old('twitter', $configer->twitter) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 ">
                                    @error('twitter')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="instagram" class="block text-sm font-medium text-gray-400 mb-1">Instagram</label>
                                    <input type="text" name="instagram" value="{{ old('instagram', $configer->instagram) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 ">
                                    @error('instagram')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="youtube" class="block text-sm font-medium text-gray-400 mb-1">Youtube</label>
                                    <input type="text" name="youtube" value="{{ old('youtube', $configer->youtube) }}" 
                                        class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 ">
                                    @error('youtube')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <!-- Content Body Card -->
                        <div class=" rounded-xl shadow-sm border border-gray overflow-hidden">
                            <div class=" px-6 py-4 border-b border-gray ">
                                <h3 class="text-[var(--primary-color)] font-bold text-lg">Content Body</h3>
                            </div>
                            <div class="p-6">
                                
                                <div class="mb-3">
                                    <label for="companydetail" class="block text-sm font-medium text-gray-400 mb-1">Company Details</label>
                                    
                                    @php
                                        $strippedContent  = strip_tags($configer->companydetail);
                                    @endphp

                                    
                                    <!-- Edit View (Hidden by default via 'd-none' simulation) -->
                                    <div id="text-area-edit">
                                        <div>
                                            <textarea name="companydetail" class="w-full bg-transparent rounded-lg   border border-gray px-4 py-2.5 focus:border-[var(--primary-color)] focus:ring-[var(--primary-color)] shadow-sm char-count summernote" rows="10" data-limit="700">{!! old('companydetail', $configer->companydetail) !!}</textarea>
                                            <div class="flex items-center gap-4 mt-2">
                                                <span class="text-sm text-gray-500 counter">0/700</span>
                                                <span class="text-sm text-red-500 error hidden">Character limit exceeded!</span>
                                            </div>
                                        </div>
                                    </div>

                                    @error('companydetail')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- Update Button Container (Hidden by default) -->
                <div class="flex justify-end mt-4" id="update_btn">
                    <button type="submit" class="flex items-center gap-2 bg-[var(--primary-color)] text-white px-6 py-2.5 rounded-lg hover:opacity-90 focus:ring-4 focus:ring-[var(--primary-color)]/30 transition-all font-medium shadow-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Save
                    </button>
                </div>

            </form>
            @endif

        </div>
    </div>
@endsection
<script>
 document.addEventListener('DOMContentLoaded', function () {

    // Logo 1 preview
    const imageInput = document.getElementById('image');
    const preview1   = document.getElementById('ImagePreview');

    if (imageInput) {
        imageInput.addEventListener('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                preview1.src = URL.createObjectURL(e.target.files[0]);
            }
        });
    }

    // Logo 2 preview
    const imageInputTwo = document.getElementById('image_two');
    const preview2     = document.getElementById('ImagePreview_two');

    if (imageInputTwo) {
        imageInputTwo.addEventListener('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                preview2.src = URL.createObjectURL(e.target.files[0]);
            }
        });
    }

});
</script>

@push('script')
@endpush
