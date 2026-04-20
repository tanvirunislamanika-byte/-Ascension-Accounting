@extends("Backend.Layouts.master")
@section('title', 'Testimonial')
@push('css')
@endpush
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Smooth fade transition */
        .fade-enter {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.3s ease-out, transform 0.3s ease-out;
        }
        .fade-enter-active {
            opacity: 1;
            transform: translateY(0);
        }

        .star-label {
    cursor: pointer;
    color: #cbd5e1; /* slate-300 */
    transition: color 0.2s ease;
}

.star-label:hover,
.star-label:hover ~ .star-label {
    color: #f59e0b; /* amber-400 */
}

input[type="radio"]:checked ~ .star-label {
    color: #f59e0b;
}

    </style>
@section('master-content')

<!-- Review list start -->

  <div class="px-6 w-full">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Testimonials</h2>
                <p class="text-slate-500 text-sm mt-1">Swipe to view and click Edit to update.</p>
            </div>
            
            <!-- Add Button (Triggers the Add Form we made earlier) -->
            <button id="toggle_add_btn" onclick="toggleForm()" class="bg-slate-900 text-white px-5 py-2.5 rounded-lg hover:bg-slate-800 shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add New
            </button>
        </div>

        <!-- Horizontal List Container -->
        <div class="relative group">
            <div class="flex flex-wrap gap-6 pb-8">   
                <!-- ================= CARD 1 ================= -->
                <!-- Form Action needs ID: route('admin.testimonials.update', $item->id) -->
                @foreach ($testimonials as $item)
                <div class="snap-center shrink-0 w-[320px] md:w-[350px]">
                    <form action="{{ route('admin.testimonialsUpdate', $item->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="bg-white rounded-2xl shadow-sm border border-slate-100 h-full flex flex-col relative overflow-hidden transition-all duration-300 hover:shadow-md">

                        @csrf
                        @method('PUT')

                        <!-- VIEW MODE -->
                        <div id="view-mode-{{ $item->id }}" class="p-6 flex flex-col h-full">
                            <div class="flex items-center gap-4 mb-4">
                            <img src="{{ $item->avatar ? \App\Support\Media::url($item->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($item->name) }}"
                                class="w-14 h-14 rounded-full object-cover border-2 border-slate-100">


                                <div>
                                    <h3 class="font-bold text-slate-900">{{ $item->name }}</h3>
                                    <p class="text-xs text-slate-500 uppercase font-semibold tracking-wider">
                                        {{ $item->position }}
                                    </p>
                                </div>
                            </div>

                            <!-- STAR DISPLAY -->
                            <div class="flex text-amber-400 mb-3 text-sm">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i data-lucide="star"
                                    class="w-4 h-4 {{ $i <= $item->rating ? 'fill-current text-amber-400' : 'text-slate-300' }}">
                                    </i>
                                @endfor
                            </div>

                            <p class="text-slate-600 text-sm italic mb-6 leading-relaxed flex-grow">
                                "{{ $item->review }}"
                            </p>

                            <div class="flex gap-2">
                                <button type="button"
                                    onclick="toggleEdit({{ $item->id }})"
                                    class="w-full py-2 rounded-lg border border-blue-500 text-slate-600 font-semibold hover:bg-slate-50 flex items-center justify-center gap-2 mt-auto">
                                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit
                                </button>
                                <a href="{{ route('admin.testimonialsDelete', $item->id) }}" class="py-2 px-3 rounded-lg border border-red-600 text-red-600 font-semibold hover:bg-red-50 flex items-center justify-center gap-1">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i> Delete
                                </a>
                            </div>

                        </div>

                        <!-- EDIT MODE -->
                        <div id="edit-mode-{{ $item->id }}"
                            class="hidden absolute inset-0 bg-white p-5 flex flex-col overflow-y-auto">

                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-bold text-slate-400 uppercase">Editing</span>
                                <button type="button"
                                    onclick="closeEdit({{ $item->id }})"
                                    class="text-slate-400 hover:text-slate-900">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <div class="space-y-3">
                                <!-- IMAGE UPDATE -->
                                <div class="flex items-center gap-3">
                                        <img src="{{ $item->avatar ? \App\Support\Media::url($item->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($item->name) }}"
                                        id="preview-image-{{ $item->id }}"
                                        class="w-14 h-14 rounded-full object-cover border">

                                    <label class="text-xs cursor-pointer text-slate-600 font-semibold">
                                        Change
                                        <input type="file"
                                            name="avatar"
                                            class="hidden"
                                            accept="image/*"
                                            onchange="previewImage(event, {{ $item->id }})">
                                    </label>
                                </div>

                                <input type="text" name="name" value="{{ $item->name }}"
                                    class="w-full text-sm p-2 rounded border border-slate-200">

                                <input type="text" name="position" value="{{ $item->position }}"
                                    class="w-full text-sm p-2 rounded border border-slate-200">

                                <textarea rows="3" name="review"
                                    class="w-full text-sm p-2 rounded border border-slate-200 resize-none">{{ $item->review }}</textarea>

                                <!-- STAR RATING -->
                                <div class="flex gap-1 rating-group" data-id="{{ $item->id }}">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <label>
                                            <input type="radio"
                                                name="rating"
                                                value="{{ $i }}"
                                                class="hidden"
                                                {{ $item->rating == $i ? 'checked' : '' }}>
                                            <i data-lucide="star"
                                                class="star-icon w-4 h-4 cursor-pointer
                                                {{ $i <= $item->rating ? 'text-amber-400 fill-current' : 'text-slate-300' }}">
                                            </i>
                                        </label>
                                    @endfor
                                </div>

                                <button type="submit"
                                    class="w-full bg-slate-900 text-white text-sm font-bold py-2 rounded hover:bg-slate-800">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                @endforeach

                <script>
                    lucide.createIcons();

                    // Toggle edit mode
                    function toggleEdit(id) {
                        // Close all first
                        document.querySelectorAll('[id^="edit-mode-"]').forEach(el => el.classList.add('hidden'));
                        document.querySelectorAll('[id^="view-mode-"]').forEach(el => el.classList.remove('hidden'));

                        // Open selected card
                        const viewMode = document.getElementById(`view-mode-${id}`);
                        const editMode = document.getElementById(`edit-mode-${id}`);
                        if (viewMode && editMode) {
                            viewMode.classList.add('hidden');
                            editMode.classList.remove('hidden');
                        }
                    }

                    // Close edit mode
                    function closeEdit(id) {
                        const viewMode = document.getElementById(`view-mode-${id}`);
                        const editMode = document.getElementById(`edit-mode-${id}`);
                        if (viewMode && editMode) {
                            viewMode.classList.remove('hidden');
                            editMode.classList.add('hidden');
                        }
                    }

                    // Reset card UI on submit
                    document.querySelectorAll('form').forEach(form => {
                        form.addEventListener('submit', () => {
                            const viewMode = form.querySelector('[id^="view-mode-"]');
                            const editMode = form.querySelector('[id^="edit-mode-"]');
                            if (viewMode && editMode) {
                                viewMode.classList.remove('hidden');
                                editMode.classList.add('hidden');
                            }
                        });
                    });

                    // IMAGE PREVIEW
                    function previewImage(event, id) {
                        const reader = new FileReader();
                        reader.onload = function() {
                            document.getElementById(`preview-image-${id}`).src = reader.result;
                        };
                        reader.readAsDataURL(event.target.files[0]);
                    }

                    // STAR RATING INTERACTIVE
                    document.querySelectorAll('.rating-group').forEach(group => {
                        const stars = group.querySelectorAll('.star-icon');
                        const radios = group.querySelectorAll('input[type="radio"]');

                        stars.forEach((star, index) => {
                            star.addEventListener('click', () => {
                                radios[index].checked = true;
                                stars.forEach((s, i) => {
                                    if (i <= index) {
                                        s.classList.add('text-amber-400', 'fill-current');
                                        s.classList.remove('text-slate-300');
                                    } else {
                                        s.classList.remove('text-amber-400', 'fill-current');
                                        s.classList.add('text-slate-300');
                                    }
                                });
                            });
                        });
                    });
                </script>

            </div>
        </div>
    </div>

    <!-- Review list end -->


    <!-- Form Container (Hidden by default) -->
    <div id="form_wrapper" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-opacity duration-300">
        
        <!-- Form Card -->
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden transform transition-transform duration-300 scale-95 opacity-0" id="form_card">
            
            <!-- Form Header -->
            <div class="bg-slate-900 p-6 flex justify-between items-center">
                <div class="text-left">
                    <h2 class="text-xl font-bold text-white">Add New Testimonial</h2>
                    <p class="text-slate-400 text-xs mt-1">Upload photo and share experience.</p>
                </div>
                <!-- Explicit Hide Button -->
                <button type="button" onclick="toggleForm()" class="text-slate-400 hover:text-white hover:bg-slate-800 p-2 rounded-lg transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Form Content -->
            <div class="p-6 md:p-8 max-h-[80vh] overflow-y-auto custom-scrollbar">
                <form action="{{ route('admin.reviewsStore') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Client Image Upload -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Client Photo</label>
                        
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-2 text-center bg-slate-50/50 hover:bg-white hover:border-slate-400 hover:shadow-sm transition-all cursor-pointer relative h-32 w-full flex items-center justify-center">
                            
                            <input type="file" id="client_image" name="avatar" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-50" onchange="previewImage(event)">
                            
                            <img id="image_preview" src="" alt="Client Preview" class="absolute inset-0 w-full h-full object-contain p-2 z-10 hidden bg-white rounded-lg">
                            
                            <div id="upload_placeholder" class="flex flex-col items-center justify-center h-full w-full z-0 transition-opacity duration-200">
                                <div class="w-8 h-8 bg-white rounded-full shadow-sm flex items-center justify-center mb-1 text-slate-400">
                                    <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                                </div>
                                <p class="text-xs font-medium text-slate-600">Click to Upload</p>
                            </div>

                        </div>
                    </div>

                    <!-- Client Name -->
                    <div class="mb-5">
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2 flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                            Client Name
                        </label>
                        <input type="text" name="name" id="name" placeholder="e.g. Imtiaz Siddique" required
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all shadow-sm">
                    </div>

                    <!-- Position & Company -->
                    <div class="mb-5">
                        <label for="position" class="block text-sm font-semibold text-slate-700 mb-2 flex items-center gap-2">
                            <i data-lucide="briefcase" class="w-4 h-4 text-slate-400"></i>
                            Position & Company
                        </label>
                        <input type="text" name="position" id="position" placeholder="e.g. Managing Director, Hypatia Ltd." required
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all shadow-sm">
                    </div>

                    <!-- Star Rating -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Rating</label>
                        <div class="flex items-center gap-2" id="star-container">

                            <!-- Radio Group -->
                            <div class="flex flex-row-reverse gap-1">

                                <input type="radio" name="rating" id="star5" value="5" class="peer hidden" checked>
                                <label for="star5" class="star-label">
                                    <i data-lucide="star" class="w-8 h-8"></i>
                                </label>

                                <input type="radio" name="rating" id="star4" value="4" class="peer hidden">
                                <label for="star4" class="star-label">
                                    <i data-lucide="star" class="w-8 h-8"></i>
                                </label>

                                <input type="radio" name="rating" id="star3" value="3" class="peer hidden">
                                <label for="star3" class="star-label">
                                    <i data-lucide="star" class="w-8 h-8"></i>
                                </label>

                                <input type="radio" name="rating" id="star2" value="2" class="peer hidden">
                                <label for="star2" class="star-label">
                                    <i data-lucide="star" class="w-8 h-8"></i>
                                </label>

                                <input type="radio" name="rating" id="star1" value="1" class="peer hidden">
                                <label for="star1" class="star-label">
                                    <i data-lucide="star" class="w-8 h-8"></i>
                                </label>

                            </div>

                            <span id="rating-text" class="text-sm font-medium text-slate-600 ml-2">(5/5)</span>
                        </div>
                    </div>

                    <!-- Testimonial Message -->
                    <div class="mb-8">
                        <label for="review" class="block text-sm font-semibold text-slate-700 mb-2 flex items-center gap-2">
                            <i data-lucide="message-square" class="w-4 h-4 text-slate-400"></i>
                            Testimonial
                        </label>
                        <textarea name="review" id="review" rows="4" placeholder="Share your experience..." required
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-transparent transition-all shadow-sm resize-none"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3.5 rounded-lg hover:bg-slate-800 transition-all shadow-lg hover:shadow-xl active:scale-[0.98] flex items-center justify-center gap-2">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        Publish Review
                    </button>

                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript Logic -->
    <script>
        lucide.createIcons();

        // --- Toggle Logic & LocalStorage ---
        const formWrapper = document.getElementById('form_wrapper');
        const formCard = document.getElementById('form_card');
        const addBtn = document.getElementById('toggle_add_btn');

        function toggleForm() {
            const isHidden = formWrapper.classList.contains('hidden');

            if (isHidden) {
                formWrapper.classList.remove('hidden');
                setTimeout(() => {
                    formCard.classList.remove('scale-95', 'opacity-0');
                    formCard.classList.add('scale-100', 'opacity-100');
                }, 10);

                localStorage.setItem('testimonialFormState', 'open');
            } else {
                formCard.classList.remove('scale-100', 'opacity-100');
                formCard.classList.add('scale-95', 'opacity-0');

                setTimeout(() => {
                    formWrapper.classList.add('hidden');
                }, 300);

                localStorage.setItem('testimonialFormState', 'closed');
            }
        }

        // --- Persistence on Reload ---
        window.addEventListener('DOMContentLoaded', () => {
            const savedState = localStorage.getItem('testimonialFormState');
            if (savedState === 'open') {
                formWrapper.classList.remove('hidden');
                setTimeout(() => {
                    formCard.classList.remove('scale-95', 'opacity-0');
                    formCard.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
        });

        // --- Image Preview Logic ---
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('image_preview');
            const placeholder = document.getElementById('upload_placeholder');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }

        // --- Star Rating Logic (FIXED) ---
    document.querySelectorAll('input[name="rating"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.getElementById('rating-text').textContent = `(${radio.value}/5)`;
        });
    });
    </script>

@endsection

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script type="text/javascript">
  
</script>
@endpush
