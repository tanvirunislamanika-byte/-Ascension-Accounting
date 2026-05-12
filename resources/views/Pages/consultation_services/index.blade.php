@extends('layouts.app')
@section('app-content')
<section class="relative bg-slate-950 bg-cover bg-center" 
    style="background-image: linear-gradient(120deg, rgba(2, 6, 23, 0.82) 0%, rgba(2, 6, 23, 0.68) 45%, rgba(2, 6, 23, 0.35) 100%), url('{{ asset('storage/uploads/service-details/background picture.jpg') }}');">

    <!-- Mobile view gap komano hoyeche -->
    <div class="max-w-6xl mx-auto px-6 pt-24 sm:pt-32 lg:pt-36 pb-20 sm:pb-24 min-h-[60vh] sm:min-h-[70vh] flex flex-col justify-center">
        
        <div class="flex flex-col gap-4 sm:gap-6">
            
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-sky-200">
                Consultation Services
            </p>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                Ascension Accounting offers a comprehensive range of services to all our clients.
            </h1>

            <p class="text-base sm:text-lg text-slate-100 leading-7 sm:leading-8 max-w-3xl">
                We are an accounting firm based in Sydney, Australia serving clients in Australia.
            </p>

        </div>
    </div>
</section>

<section class="relative bg-[var(--bg-secondary)]">
    <div class="max-w-6xl mx-auto py-16">
        <div class="px-6 text-center mb-10">
            <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(11,103,144,0.12)] px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Our Consulting Services</span>
            <h2 class="mt-4 text-3xl md:text-4xl font-extrabold text-slate-950">Consultation Services We Provide</h2>
            <p class="mt-3 text-sm md:text-base text-slate-600 max-w-3xl mx-auto">Explore the core accounting and advisory services designed to support your business.</p>
        </div>

        <div class="grid gap-10 lg:grid-cols-2 xl:grid-cols-3">

    @foreach(($consultationServices ?? []) as $service)
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">

            <!-- Image (height komano) -->
            <img 
                src="{{ \App\Support\Media::url($service->image) }}" 
                alt="{{ $service->title }}"
                class="h-40 w-full rounded-2xl object-cover"
            >

            <!-- Title -->
            <h2 class="mt-4 text-xl font-bold text-slate-900">
                {{ $service->title }}
            </h2>

            <!-- Description (line clamp for height control) -->
            <p class="mt-2 text-sm leading-6 text-slate-600 line-clamp-3">
                {{ $service->description }}
            </p>

        </div>
    @endforeach

</div>
            
    </div>
</section>

<section class="relative bg-slate-950 text-white">
    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-8 sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-sky-300">Professional Support</p>
            <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold">We provide professional and ethical accounting and taxation services.</h2>
            <p class="mt-4 text-sm leading-7 text-slate-200 max-w-3xl">
                We can assist you with refining your needs and developing an accounting or tax plan solution for your personal or business
                finances going forward.
            </p>
            <div class="mt-6">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100">Talk to our team</a>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#0C4A6E] via-[#075985] to-sky-700 px-6 py-16 md:px-12 md:py-18 lg:px-24 lg:py-20 text-center shadow-2xl shadow-sky-100/80">
            <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-cyan-200/20 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-5xl mx-auto">
                <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-100">
                    Contact Us
                </span>
                <h2 class="mt-5 text-3xl md:text-5xl font-extrabold text-white leading-tight">
                    We are here to answer your questions 24/7
                </h2>
                <p class="mt-4 text-lg md:text-xl text-sky-100 font-medium">
                    Need for accounting solution services
                </p>

                <div class="mt-10">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white px-10 py-4 text-lg font-bold text-sky-700 shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-sky-50">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
