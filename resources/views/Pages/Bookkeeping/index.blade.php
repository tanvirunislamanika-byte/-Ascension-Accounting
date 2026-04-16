@extends('layouts.app')

@section('title', optional($serviceDetail)->page_title ?: 'Service Details')

@section('app-content')

<!-- HERO SECTION -->
<section class="relative h-[300px] md:h-[450px] w-full overflow-hidden">
    
    <img src="{{ optional($serviceDetail)->banner_image ?: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1920&q=80' }}" 
         class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-[#0C4A6E]/70"></div>

    <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
        
        <!-- Breadcrumb -->
        <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
            <a href="{{ route('home') }}" class="text-sky-200 hover:text-white">Home</a>
            <i class="fas fa-chevron-right text-xs mx-2 text-sky-300"></i>
            <span class="text-white">
                {{ optional($serviceDetail)->page_title ?: 'Service' }}
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-4xl md:text-6xl font-extrabold text-white">
            {{ optional($serviceDetail)->page_title ?: 'Service Details' }}
        </h1>

        <!-- Subtitle -->
        <p class="text-sky-100 mt-4 text-lg max-w-2xl">
            {{ optional($serviceDetail)->top_intro_text ?: 'Service description goes here.' }}
        </p>
    </div>
</section>


<!-- MAIN CONTENT -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">

        <!-- Intro Highlight Box (Modified: Left & Right Border) -->
        <div class="bg-white p-10 rounded-2xl shadow-xl mb-16 border-l-4 border-r-4 border-sky-500 relative overflow-hidden">
            
            <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full -mr-16 -mt-16"></div>

            <div class="relative z-10">
                
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-sky-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-briefcase text-2xl text-[#0C4A6E]"></i>
                    </div>

                    <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">
                        {{ optional($serviceDetail)->content_heading ?: 'Service Heading' }}
                    </h2>
                </div>

                {{-- POINT WISE DYNAMIC --}}
                @php
                    $points = explode("\n", optional($serviceDetail)->details_content);
                @endphp

                <ul class="space-y-3 text-gray-700 text-lg">
                    @foreach($points as $point)
                        @if(trim($point))
                            <li class="flex items-start gap-2">
                                <span class="text-sky-500 mt-1">✔</span>
                                <span>{{ $point }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>

            </div>
        </div>


        {{-- FALLBACK CONTENT --}}
        @if(!$serviceDetail || !$serviceDetail->details_content)

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">

            <div class="bg-white p-6 shadow rounded-xl">
                <h3 class="font-bold mb-2">Feature 1</h3>
                <p class="text-gray-600 text-sm">Default feature content.</p>
            </div>

            <div class="bg-white p-6 shadow rounded-xl">
                <h3 class="font-bold mb-2">Feature 2</h3>
                <p class="text-gray-600 text-sm">Default feature content.</p>
            </div>

            <div class="bg-white p-6 shadow rounded-xl">
                <h3 class="font-bold mb-2">Feature 3</h3>
                <p class="text-gray-600 text-sm">Default feature content.</p>
            </div>

        </div>

        @endif


        <!-- CTA -->
        <div class="bg-[#0C4A6E] text-white text-center p-10 rounded-2xl shadow-2xl">
            
            <h2 class="text-3xl font-bold mb-4">
                {{ optional($serviceDetail)->cta_title ?: 'Contact Us' }}
            </h2>

            <p class="mb-6 text-sky-100">
                {{ optional($serviceDetail)->cta_text ?: 'Need help? Get in touch now.' }}
            </p>

            <a href="{{ route('contact') }}"
               class="inline-block bg-white text-[#0C4A6E] px-8 py-3 rounded-full font-bold hover:bg-sky-50 transition">
                Contact
            </a>

        </div>

    </div>
</section>


@endsection