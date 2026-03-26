@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')
 
    <!-- Centered Container -->
    <div class="w-full flex items-center justify-center p-4">
        <!-- Form Card -->
        <form 
            class="space-y-6 w-full"
            method="POST"
            action="{{ route('admin.reasons.store') }}"
            enctype="multipart/form-data">
            @csrf
        <div class="w-full  bg-white p-6 md:p-8 rounded-xl shadow-l">
            
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Add a Reason to why Choose CBL</h2>

            <!-- Icon Input Field (Changed to Image/File Upload) -->
            <div>
                <label for="icon" class="block mb-2 text-sm font-medium text-gray-700">
                    Icon (Image)
                </label>
                <input 
                    type="file" 
                    id="icon" 
                    name="icon" 
                    accept="image/*"
                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition duration-200" 
                >
                <p class="mt-1 text-xs text-gray-500">Upload a PNG, JPG, or SVG file.</p>
            </div>

            <!-- Title Input Field -->
            <div>
                <label for="title" class="block mb-2 text-sm font-medium text-gray-700">
                    Title
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <input type="text" id="title" name="title" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-3 transition duration-200" 
                           placeholder="Enter item title">
                </div>
            </div>

            <!-- Description Textarea -->
            <div>
                <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea id="description" name="description" rows="4" 
                          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 transition duration-200 resize-none" 
                          placeholder="Write a detailed description..."></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full mt-4 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center transition duration-300 ease-in-out transform hover:scale-[1.01]">
                Save Changes
            </button>

        </div>
        </form>
    </div>




@endsection
<!-- for clients edit and view card start -->

    

@push('script')
@endpush