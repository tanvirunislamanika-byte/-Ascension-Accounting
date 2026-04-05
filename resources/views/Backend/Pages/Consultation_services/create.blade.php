@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')

    <div class="px-6 w-full">
        <div class="w-full bg-white rounded-2xl shadow-2xl overflow-hidden p-6 md:p-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Consultation Service</h2>
            <p class="text-gray-500 mb-8">Add a new consultation service with image, title, description, and status.</p>

            <form class="space-y-6" method="POST" action="{{ route('admin.consultation.services.store') }}" enctype="multipart/form-data">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Service Image</label>
                    <label class="relative flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition group overflow-hidden">
                        <div id="consultImagePlaceholder" class="flex flex-col items-center justify-center">
                            <svg class="w-8 h-8 mb-2 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm text-gray-500 group-hover:text-indigo-500"><span class="font-semibold">Click to upload</span> or drag</p>
                        </div>

                        <img id="consultImagePreview" class="absolute inset-0 w-full h-full object-contain p-2 hidden" src="#" alt="Service Image Preview">
                        <input id="consultImageInput" name="image" type="file" class="hidden" accept="image/*" />
                    </label>
                </div>

                <div>
                    <label for="consultTitle" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                    <input type="text" id="consultTitle" name="title" placeholder="e.g. Financial Forecasting"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" required>
                </div>

                <div>
                    <label for="consultDescription" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="consultDescription" name="description" rows="4" placeholder="Write a short description..."
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-none" required></textarea>
                </div>

                <div>
                    <label for="consultStatus" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="consultStatus" name="status"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                        <option value="enable">Enable</option>
                        <option value="disable">Disable</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full py-3 px-6 bg-indigo-600 text-white font-semibold rounded-xl shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200 transform hover:scale-[1.01]">
                    Submit
                </button>
            </form>
        </div>
    </div>

@endsection
@push('script')
<script>
    const consultImageInput = document.getElementById('consultImageInput');
    const consultImagePreview = document.getElementById('consultImagePreview');
    const consultImagePlaceholder = document.getElementById('consultImagePlaceholder');

    consultImageInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (evt) {
            consultImagePreview.src = evt.target.result;
            consultImagePreview.classList.remove('hidden');
            consultImagePlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
