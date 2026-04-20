@extends('layouts.app')
@section('title', optional($serviceDetail)->page_title ?: (optional($service)->service_name ?: 'Service Details'))
@section('app-content')

    <!-- Hero Section -->
    <section class="relative h-80 w-full overflow-hidden">
        <!-- Background Image -->
        <img src="{{ $serviceDetail && $serviceDetail->image ? \App\Support\Media::url($serviceDetail->image) : asset('Frontend/service-hero.jpg') }}"
             alt="{{ optional($serviceDetail)->page_title ?: optional($service)->service_name ?: 'Service Details' }}"
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#0C4A6E]/70"></div>

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
            <!-- Breadcrumb -->
            <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
                <a href="{{ route('home') }}" class="text-sky-200 hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs mx-2 text-sky-300"></i>
                <span class="text-white font-medium">{{ $service->service_name }}</span>
            </div>
            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-extrabold text-white uppercase tracking-wide drop-shadow-lg">
                {{ optional($serviceDetail)->page_title ?: optional($service)->service_name ?: 'Service Details' }}
            </h1>
            <p class="text-sky-100 mt-4 text-lg max-w-2xl">
                {{ optional($serviceDetail)->top_intro_text ?: 'Ascension Accounting offers comprehensive services to all our clients.' }}
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Service Content -->
            <div class="bg-white p-10 rounded-3xl shadow-xl mb-16 border-l-4 border-sky-500 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full -mr-16 -mt-16 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-sky-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-cogs text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">{{ optional($serviceDetail)->content_heading ?: optional($service)->service_name ?: 'Service Overview' }}</h2>
                    </div>
                    <div class="text-gray-700 text-lg leading-relaxed">
                        {!! optional($serviceDetail)->details_content ?: optional($service)->description ?: 'We provide expert service details. Please contact us for more information.' !!}
                    </div>
                </div>
            </div>

            <!-- Service Image if available -->
            @if($service->logo)
            <div class="text-center mb-16">
                <img src="{{ \App\Support\Media::url($service->logo) }}"
                     alt="{{ $service->service_name }}"
                     class="max-w-full h-auto rounded-2xl shadow-xl mx-auto">
            </div>
            @endif

            <!-- Call to Action -->
            <div class="text-center">
                <div class="bg-gradient-to-r from-[#0C4A6E] to-sky-600 p-10 rounded-3xl text-white">
                    <h3 class="text-2xl md:text-3xl font-bold mb-4">Need {{ $service->service_name }} Services?</h3>
                    <p class="text-sky-100 mb-6 text-lg">Contact us today to discuss your requirements and get a personalized quote.</p>
                    <a href="{{ route('contact') }}" class="inline-block bg-white text-[#0C4A6E] px-8 py-3 rounded-full font-bold hover:bg-sky-50 transition duration-300">
                        Get Started
                    </a>
                </div>
            </div>

        </div>
    </section>

@endsection
