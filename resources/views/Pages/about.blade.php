@extends('layouts.app')
@section('title', 'About Us')
@section('app-content')

    <section class="relative overflow-hidden bg-white py-8 pt-28 md:pt-32 lg:pt-36">
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-emerald-100/40 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full bg-sky-100/50 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-24">
                <div>
                    <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-wider text-[var(--accent-dark)]">
                        About Us
                    </span>
                    <h1 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-[var(--text-primary)]">
                        We <span class="text-accent-gradient">execute</span> our ideas from the start to finish.
                    </h1>

                    <div class="mt-6 space-y-5 text-lg leading-relaxed text-gray-600">
                        <p>
                            Our firm provides tailored solutions that meet the unique needs of each client, ensuring personalized attention and customized strategies. With a solid background in accounting and tax services, our firm brings a wealth of knowledge and experience, ensuring clients receive accurate and reliable advice.
                        </p>
                        <p class="rounded-r-2xl border-l-4 border-[var(--accent)] bg-emerald-50 px-5 py-4 text-[var(--text-primary)]">
                            Our firm prioritizes the client's interests, focusing on building long-term relationships based on trust and transparency. We stay up-to-date with the latest industry trends and technologies, offering innovative solutions that help clients streamline their processes and improve efficiency.
                        </p>
                    </div>

                    <div class="mt-10 grid grid-cols-2 gap-6">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
                            <h4 class="text-3xl font-bold text-[var(--text-primary)]">10+</h4>
                            <p class="mt-2 text-sm text-gray-500">Years Experience</p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
                            <h4 class="text-3xl font-bold text-[var(--text-primary)]">500+</h4>
                            <p class="mt-2 text-sm text-gray-500">Happy Clients</p>
                        </div>
                    </div>
                </div>

                <div class="relative floating-image-soft">
                    <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-[2rem] bg-[var(--accent-dark)]/15"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-slate-100 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                             alt="Professional Accounting Team"
                             class="w-full h-full object-cover">
                    </div>

                    <div class="absolute -bottom-6 right-6 rounded-3xl bg-white/95 px-6 py-5 shadow-xl backdrop-blur-sm">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Trusted Partner</p>
                        <p class="mt-2 text-2xl font-bold text-[var(--text-primary)]">Accounting with clarity</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="relative overflow-hidden p-6 md:p-10 lg:p-14 shadow-2xl shadow-slate-200/70">
        <div class="absolute top-0 right-0 w-72 h-72 bg-sky-100/50 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-100/50 rounded-full blur-3xl"></div>

        <div class=" max-w-7xl mx-auto relative z-10 grid grid-cols-1 lg:grid-cols-[0.95fr_1.05fr] gap-12 items-start">
            <div class="text-slate-900">
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                    Why Choose Us
                </span>
                <h2 class="mt-5 text-3xl md:text-4xl xl:text-5xl font-extrabold leading-tight text-[var(--text-primary)]">
                    Bringing accounting solutions and ideas
                </h2>
                <p class="mt-5 max-w-3xl text-base md:text-lg leading-8 text-slate-600">
                    As a registered tax agent, we are recognised by the Australian Taxation Office (ATO), ensuring clients receive reliable, compliant, and practical tax advice with service that stays focused on long-term financial success.
                </p>

                <div class="relative floating-image-soft mt-10">
                    <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-[2rem] bg-[var(--accent-dark)]/10"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-xl">
                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Why Choose Ascension Accounting"
                                class="h-full w-full object-cover">
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white/80 px-5 py-4">
                        <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[var(--accent-dark)]">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">ATO Registered Expertise</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">Recognised tax agent support that keeps every service accurate, compliant, and dependable.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white/80 px-5 py-4">
                        <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-700">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Tailored Client Service</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">Every client receives support shaped around their goals, structure, and financial priorities.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white/80 px-5 py-4">
                        <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Proactive Guidance</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">We keep clients informed about regulation updates, tax strategies, and planning opportunities.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white/80 px-5 py-4">
                        <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-700">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Technology-Driven Delivery</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">Modern tools, speech recognition, and IT innovation improve speed, efficiency, and accuracy.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white/80 px-5 py-4">
                        <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-700">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Future-Ready Solutions</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">We continuously adapt our services to match industry trends and evolving client needs.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white/80 px-5 py-4">
                        <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-cyan-100 text-cyan-700">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Ethical and Trusted</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">High professional ethics build trust, credibility, and confidence in every client relationship.</p>
                        </div>
                    </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#0C4A6E] via-[#075985] to-sky-700 px-6 py-16 md:px-12 md:py-18 lg:px-24 lg:py-20 text-center shadow-2xl shadow-sky-100/80">
                <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-cyan-200/20 rounded-full blur-3xl"></div>

                <div class="relative z-10 max-w-6xl mx-auto">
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
    
