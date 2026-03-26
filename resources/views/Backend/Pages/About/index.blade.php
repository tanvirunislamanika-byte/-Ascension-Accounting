@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')
    
    <!-- Centered Container -->
    <div class="min-h-screen flex items-center p-4">
        <!-- Form Card -->
        <form class="w-full bg-white p-6 md:p-8 rounded-xl shadow-lg"
            method="POST"
            action="{{ route('admin.about.update') }}">
            @csrf

            <!-- Heading -->
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Update About</h2>

            <!-- Tag Input -->
            <div>
                <label for="tag" class="block mb-2 text-sm font-medium text-gray-700">
                    Tag
                </label>
                <input type="text" id="tag" name="tag"
                    value="{{ old('tag', $about->tag ?? '') }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 transition duration-200"
                    placeholder="e.g., Personal, Bio, Work">

                @error('tag')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Title Input -->
            <div>
                <label for="title" class="block mb-2 text-sm font-medium text-gray-700">
                    Title
                </label>
                <input type="text" id="title" name="title"
                    value="{{ old('title', $about->title ?? '') }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 transition duration-200"
                    placeholder="Enter a title">

                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description Textarea -->
            <div>
                <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea id="description" name="description" rows="4"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 transition duration-200 resize-none"
                        placeholder="Write your description here...">{{ old('description', $about->description ?? '') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full mt-4 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center transition duration-300 ease-in-out transform hover:scale-[1.01]">
                Update
            </button>
        </form>
    </div>



@endsection
<!-- for clients edit and view card start -->

    

@push('script')
@endpush