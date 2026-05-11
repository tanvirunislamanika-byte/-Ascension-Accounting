@extends('layouts.app')

@section('title', optional($serviceDetail)->page_title ?: 'Service')

@section('app-content')

<!-- HERO SECTION -->
<section class="relative h-[300px] md:h-[450px] w-full overflow-hidden">
    
    <img src="{{ optional($serviceDetail)->banner_image ?: 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1600&q=80' }}"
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Intro Box -->
        <div class="bg-white p-10 rounded-2xl shadow-xl mb-16 border-l-4 border-sky-500 relative overflow-hidden">
            
            <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full -mr-16 -mt-16"></div>

            <div class="relative z-10">
                
                <!-- Heading -->
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-sky-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-briefcase text-2xl text-[#0C4A6E]"></i>
                    </div>

                    <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">
                        {{ optional($serviceDetail)->content_heading ?: 'Overview' }}
                    </h2>
                </div>

                {{-- IMAGE --}}
                @php
                    $sideImage = optional($serviceDetail)->image;
                    $sideImageUrl = null;

                    if ($sideImage) {
                        $sideImageUrl = str_starts_with($sideImage, 'http://') || str_starts_with($sideImage, 'https://')
                            ? $sideImage
                            : asset('storage/' . ltrim($sideImage, '/'));
                    }
                @endphp

                @if($sideImageUrl)
                    <img
                        src="{{ $sideImageUrl }}"
                        alt="{{ optional($serviceDetail)->page_title ?: 'Service image' }}"
                        class="float-right w-72 md:w-80 aspect-[4/3] object-cover rounded-2xl shadow-lg ml-6 mb-4"
                        loading="lazy"
                    >
                @endif

                {{-- POINTS --}}
                @php
                    $points = explode("\n", optional($serviceDetail)->details_content);

                    $renderQuoted = function ($text) {
                        $pattern = '/"([^"]*)"|“([^”]*)”/u';

                        if (!preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE)) {
                            return e($text);
                        }

                        $out = '';
                        $offset = 0;

                        foreach ($matches[0] as $i => $match) {
                            $matchText = $match[0];
                            $matchPos = $match[1];

                            $out .= e(substr($text, $offset, $matchPos - $offset));

                            $inner = $matches[1][$i][0] !== '' ? $matches[1][$i][0] : $matches[2][$i][0];
                            $out .= '<span class="font-bold text-sky-400">' . e($inner) . '</span>';

                            $offset = $matchPos + strlen($matchText);
                        }

                        $out .= e(substr($text, $offset));

                        return $out;
                    };
                @endphp

                <ul class="space-y-3 text-gray-700 text-lg text-justify">
                    @foreach($points as $point)
                        @php $trimmed = trim($point); @endphp

                        @if($trimmed !== '')
                            <li class="text-justify">
                                {!! $renderQuoted($trimmed) !!}
                            </li>
                        @endif
                    @endforeach
                </ul>

                <div class="clear-both"></div>

            </div>
        </div>


        {{-- FALLBACK --}}
        @if(!$serviceDetail || !$serviceDetail->details_content)

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            <div class="bg-white p-6 shadow rounded-xl">
                <h3 class="font-bold mb-2">Structured</h3>
                <p class="text-gray-600 text-sm">Setup business properly.</p>
            </div>

            <div class="bg-white p-6 shadow rounded-xl">
                <h3 class="font-bold mb-2">Protected</h3>
                <p class="text-gray-600 text-sm">Legal & tax safe.</p>
            </div>

            <div class="bg-white p-6 shadow rounded-xl">
                <h3 class="font-bold mb-2">Prepared</h3>
                <p class="text-gray-600 text-sm">Review before deal.</p>
            </div>
        </div>

        @endif


        <!-- CTA -->
        <div class="bg-[#0C4A6E] rounded-3xl p-10 md:p-12 text-center shadow-2xl">
            
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                {{ optional($serviceDetail)->cta_title ?: 'Contact Us' }}
            </h2>

            <p class="text-sky-100 text-xl mb-8">
                {{ optional($serviceDetail)->cta_text ?: 'Need help? Get in touch now.' }}
            </p>

            <a href="{{ route('contact') }}"
               class="inline-block bg-white text-[#0C4A6E] font-bold px-10 py-4 rounded-full hover:bg-sky-50 transition">
                Contact Us
            </a>

        </div>

    </div>
</section>

@endsection