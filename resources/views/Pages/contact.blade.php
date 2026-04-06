@extends('layouts.app')
@section('title', 'Contact Us')
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

@section('app-content')

    @php
        $contactEmail = optional($configer)->contact_email ?? 'info@ascension-accounting.com.au';
        $contactPhone = optional($configer)->contact_num ?? '0497823363';
    @endphp

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#4f46e5'
            });
        });
    </script>
    @endif

    <section class="relative overflow-hidden bg-white pt-28 md:pt-32 lg:pt-36">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1554224154-22dec7ec8818?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80"
                 alt="Contact Ascension Accounting"
                 class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(12,74,110,0.88),rgba(15,23,42,0.72))]"></div>
        <div class="absolute right-0 top-0 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-sky-300/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8 lg:pb-24">
            <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="text-white">
                    <span class="inline-flex items-center rounded-full border border-white/15 bg-sky-500/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-white">
                        Contact Us
                    </span>
                    <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Let&apos;s talk about the right <span class="text-sky-200">accounting solution</span> for your business
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-sky-50/90">
                        Reach out for accounting, bookkeeping, tax, or business advisory support. We make it easy to ask questions, explain your needs, and get practical guidance quickly.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4 text-sm font-semibold text-sky-100">
                        <a href="{{ route('home') }}" class="rounded-full border border-white/15 bg-white/10 px-4 py-2 transition hover:bg-white/15">Home</a>
                        <span class="text-white/50">/</span>
                        <span class="rounded-full border border-emerald-300/30 bg-emerald-400/15 px-4 py-2 text-emerald-100">Contact Us</span>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-sky-100">Fast Replies</p>
                            <p class="mt-3 text-2xl font-bold text-white">24/7</p>
                            <p class="mt-2 text-sm leading-6 text-sky-100/80">We are here to answer your questions whenever you need support.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-sky-100">Trusted Service</p>
                            <p class="mt-3 text-2xl font-bold text-white">Professional</p>
                            <p class="mt-2 text-sm leading-6 text-sky-100/80">Clear, ethical guidance for personal and business financial needs.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-sky-100">Location</p>
                            <p class="mt-3 text-2xl font-bold text-white">Sydney</p>
                            <p class="mt-2 text-sm leading-6 text-sky-100/80">Serving clients across Australia with practical accounting solutions.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/95 p-8 text-slate-900 shadow-2xl shadow-slate-950/30 backdrop-blur-xl sm:p-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Direct Contact</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-950">Talk to our team today</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">
                        Share your question or request a quote. We will review your details and get back to you as soon as possible.
                    </p>

                    <div class="mt-8 space-y-4">
                        <a href="mailto:{{ $contactEmail }}" class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-emerald-300 hover:bg-white">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-[var(--accent-dark)]">
                                <i class="fas fa-envelope text-lg"></i>
                            </span>
                            <span>
                                <span class="block text-sm font-semibold uppercase tracking-[0.14em] text-slate-500">Email</span>
                                <span class="mt-1 block text-base font-bold text-slate-900">{{ $contactEmail }}</span>
                            </span>
                        </a>

                        <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-sky-300 hover:bg-white">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                                <i class="fas fa-phone-alt text-lg"></i>
                            </span>
                            <span>
                                <span class="block text-sm font-semibold uppercase tracking-[0.14em] text-slate-500">Phone</span>
                                <span class="mt-1 block text-base font-bold text-slate-900">{{ $contactPhone }}</span>
                            </span>
                        </a>

                        <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                <i class="fas fa-map-marker-alt text-lg"></i>
                            </span>
                            <span>
                                <span class="block text-sm font-semibold uppercase tracking-[0.14em] text-slate-500">Office</span>
                                <span class="mt-1 block text-base font-bold text-slate-900">18 Hillcrest Street, Wiley Park NSW 2195, Australia</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1.08fr_0.92fr]">
                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70 md:p-10">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(11,103,144,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                            Send A Message
                        </span>
                        <h2 class="mt-5 text-3xl font-extrabold text-slate-950 md:text-4xl">Request a consultation</h2>
                        <p class="mt-4 text-base leading-8 text-slate-600">
                            Fill out the form below and tell us what you need. We&apos;ll get back to you with the right next step.
                        </p>
                    </div>

                    @if (session('success'))
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: @json(session('success')),
                                    confirmButtonColor: '#0B6790'
                                });
                            });
                        </script>
                        <div class="mt-8 rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mt-8 rounded-3xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-8 rounded-3xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                            Please check the required fields and try again.
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="mt-8">
                        @csrf
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-800">Full Name</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="John Doe"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                                @error('name')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-800">Email Address</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="john@example.com"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                                @error('email')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="mb-2 block text-sm font-semibold text-slate-800">Phone Number</label>
                                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="+61 400 000 000"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                                @error('phone')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="service" class="mb-2 block text-sm font-semibold text-slate-800">Select Service</label>
                                <select id="service" name="service"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                                    <option value="">Choose a service</option>
                                    <option value="Accounting Services" {{ old('service') == 'Accounting Services' ? 'selected' : '' }}>Accounting Services</option>
                                    <option value="Tax Services" {{ old('service') == 'Tax Services' ? 'selected' : '' }}>Tax Services</option>
                                    <option value="Bookkeeping Services" {{ old('service') == 'Bookkeeping Services' ? 'selected' : '' }}>Bookkeeping Services</option>
                                    <option value="Company Registration" {{ old('service') == 'Company Registration' ? 'selected' : '' }}>Company Registration</option>
                                </select>
                                @error('service')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="message" class="mb-2 block text-sm font-semibold text-slate-800">Message</label>
                                <textarea id="message" name="message" rows="6" placeholder="Tell us about your accounting or tax needs..."
                                    class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm leading-7 text-slate-500">
                                Need quick help? Email us directly or call for immediate support.
                            </p>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-full bg-[var(--accent)] px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition hover:-translate-y-1 hover:bg-[var(--accent-dark)]">
                                Submit Request
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-8">
                    <div class="rounded-[2rem] border border-slate-200 bg-[linear-gradient(145deg,#0f172a,#0c4a6e)] p-8 text-white shadow-xl shadow-slate-300/50">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-cyan-100">Why Clients Contact Us</p>
                        <h3 class="mt-4 text-2xl font-extrabold">Practical help for real business needs</h3>

                        <div class="mt-8 space-y-5">
                            <div class="flex gap-4">
                                <span class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-cyan-100">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="text-lg font-bold">Tax and compliance support</h4>
                                    <p class="mt-1 text-sm leading-7 text-slate-200">Get guidance on lodgements, planning, reporting, and ATO-related matters.</p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <span class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-cyan-100">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="text-lg font-bold">Bookkeeping and payroll</h4>
                                    <p class="mt-1 text-sm leading-7 text-slate-200">Stay organised with cleaner records, payroll handling, and day-to-day reporting support.</p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <span class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-cyan-100">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="text-lg font-bold">Business advice</h4>
                                    <p class="mt-1 text-sm leading-7 text-slate-200">Ask about business structure, accounting systems, and financial planning for future growth.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Office Hours</p>
                        <h3 class="mt-3 text-2xl font-extrabold text-slate-950">We&apos;re available when you need us</h3>
                        <div class="mt-6 space-y-4 text-sm leading-7 text-slate-600">
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 px-4 py-3">
                                <span class="font-semibold text-slate-900">Monday - Friday</span>
                                <span>9:00 AM - 5:00 PM</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 px-4 py-3">
                                <span class="font-semibold text-slate-900">Response Time</span>
                                <span>As soon as possible</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 px-4 py-3">
                                <span class="font-semibold text-slate-900">Service Area</span>
                                <span>Australia-wide</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-xl shadow-slate-200/70">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-2xl font-extrabold text-slate-950">Find us on the map</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Visit our Wiley Park office or contact us online for support anywhere in Australia.</p>
                </div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d299616.6894312598!2d150.91089021327255!3d-33.932718846934634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e0!4m3!3m2!1d23.8201018!2d90.3671948!4m5!1s0x6b12bbe66eeecbf1%3A0x1f9fbb2ef66cbe8c!2s18%20Hillcrest%20St%2C%20Wiley%20Park%20NSW%202195%2C%20Australia!3m2!1d-33.9258312!2d151.06561729999999!5e0!3m2!1sen!2sbd!4v1775043750683!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
@endsection
