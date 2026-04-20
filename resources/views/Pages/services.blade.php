@extends('layouts.app')
@section('title', 'About Us')
@section('app-content')

    <!-- Page Header -->
    <section class="bg-white mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Our Services</h1>
            <p class="text-gray-500 max-w-2xl mx-auto text-sm md:text-base">
                Comprehensive legal, financial, and digital solutions tailored for your business success.
            </p>
        </div>
    </section>

    <!-- Services Grid Section -->
    <section class="py-6 mb-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Grid: 1 col mobile, 2 col tablet, 4 col desktop -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- CARD 1: Income Tax -->
                 @foreach($services as $service)
                <a href="{{ url('/services/' . $service->id) }}" class="bg-white rounded-xl border border-gray-300 p-8 hover:-translate-y-2 hover:shadow-2xl hover:border-blue-500 transition-all duration-300 flex flex-col items-center text-center group">
                    <!-- Centered Large Icon -->
                    <div class="w-20 h-20 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 mb-6 shadow-sm group-hover:scale-110 transition-transform duration-300">
                       <img class="w-full h-full object-contain p-3" src="{{ \App\Support\Media::url($service->logo) }}" alt="">
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-900 mb-4">{{ $service->service_name }}</h3>
                    
                    <!-- One Line Description -->
                    <p class="text-xs text-gray-500 leading-relaxed">
                        {{ $service->description }}
                    </p>
                </a>
                    @endforeach
                
            </div>
        </div>
    </section>

@endsection
