@extends('layouts.app')
@section('title', $service->page_title ?: $service->service_name)
@section('app-content')

@php
    $contactEmail = optional($configer)->contact_email ?? 'info@ascension-accounting.com.au';
    $contactPhone = optional($configer)->contact_num ?? '0497823363';
@endphp

<section class="relative overflow-hidden bg-white pt-28 md:pt-32 lg:pt-36">
    <div class="absolute inset-0 bg-[linear-gradient(135deg,#0f172a,#0c4a6e)]"></div>
    <div class="absolute right-0 top-0 h-96 w-96 rounded-full bg-emerald-400/15 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-sky-300/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8 lg:pb-24">
        <div class="grid items-center gap-12 lg:grid-cols-[0.95fr_1.05fr]">
            <div class="text-white">
                <span class="inline-flex items-center rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-sky-100">
                    Service Details
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl">
                    {{ $service->page_title ?: $service->service_name }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-sky-50/90">
                    {{ $service->page_intro ?: $service->description ?: 'Learn more about this service and send us your request directly from this page.' }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4 text-sm font-semibold text-sky-100">
                    <a href="{{ route('home') }}" class="rounded-full border border-white/15 bg-white/10 px-4 py-2 transition hover:bg-white/15">Home</a>
                    <span class="text-white/50">/</span>
                    <a href="{{ route('services') }}" class="rounded-full border border-white/15 bg-white/10 px-4 py-2 transition hover:bg-white/15">Services</a>
                    <span class="text-white/50">/</span>
                    <span class="rounded-full border border-emerald-300/30 bg-emerald-400/15 px-4 py-2 text-emerald-100">{{ $service->service_name }}</span>
                </div>
            </div>

            <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 p-6 shadow-2xl shadow-slate-950/30 backdrop-blur-xl sm:p-8">
                <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-6">
                    @if($service->detail_image)
                        <img src="{{ \App\Support\Media::url($service->detail_image) }}" alt="{{ $service->service_name }}" class="mx-auto max-h-72 w-auto rounded-2xl object-contain">
                    @elseif($service->logo)
                        <img src="{{ \App\Support\Media::url($service->logo) }}" alt="{{ $service->service_name }}" class="mx-auto max-h-72 w-auto rounded-2xl object-contain">
                    @else
                        <div class="flex min-h-[260px] items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white text-sm font-medium text-slate-400">
                            No service image uploaded
                        </div>
                    @endif
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <a href="mailto:{{ $contactEmail }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:text-[var(--accent-dark)]">
                        Email: {{ $contactEmail }}
                    </a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:text-sky-700">
                        Phone: {{ $contactPhone }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70 md:p-10">
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                    About This Service
                </span>
                <h2 class="mt-5 text-3xl font-extrabold text-slate-950 md:text-4xl">
                    {{ $service->detail_heading ?: ('Professional help for ' . $service->service_name) }}
                </h2>
                <div class="mt-5 whitespace-pre-line text-base leading-8 text-slate-600">
                    {{ $service->detail_content ?: ($service->description ?: 'Send us your requirements and we will guide you with the right next step for this service.') }}
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70 md:p-10">
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                    Contact For This Service
                </span>
                <h2 class="mt-5 text-3xl font-extrabold text-slate-950">Request {{ $service->service_name }}</h2>
                <p class="mt-4 text-base leading-8 text-slate-600">
                    Fill out the form below. This request will be submitted specifically for <span class="font-semibold text-slate-900">{{ $service->service_name }}</span>.
                </p>

                <form action="{{ route('contact.store') }}" method="POST" class="mt-8 space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-800">Full Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-800">Email Address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-800">Phone Number</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="service" class="mb-2 block text-sm font-semibold text-slate-800">Selected Service</label>
                            <input id="service" type="text" value="{{ $service->service_name }}" class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-5 py-3.5 text-sm font-semibold text-slate-900 outline-none" readonly>
                            <input type="hidden" name="service" value="{{ $service->service_name }}">
                        </div>
                    </div>

                    <div>
                        <label for="message" class="mb-2 block text-sm font-semibold text-slate-800">Message</label>
                        <textarea id="message" name="message" rows="6" class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-[var(--accent)] px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition hover:-translate-y-1 hover:bg-[var(--accent-dark)]">
                        Submit Service Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
