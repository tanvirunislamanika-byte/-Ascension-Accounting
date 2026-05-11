@extends('layouts.app')
@section('title', 'Home')

@push('css')
@endpush
 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>


@section('app-content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

<!-- Hero Section -->
<section class="hero-section relative">
    <!-- Background -->
    <div class="hero-bg">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
        <div class="grid-pattern"></div>
    </div>

    <!-- Content -->
     <div class="relative z-10 max-w-7xl mx-auto px-6 pt-2 pb-20 sm:py-20">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <!-- Left Content -->
            <div class="text-center lg:text-left">
                <!-- Badge -->
                <div class="reveal mb-6" data-delay="0">
                    <span class="badge-new">
                        <span class="w-2 h-2 bg-[var(--accent)] rounded-full animate-pulse"></span>
                        New! Check out our latest features
                    </span>
                </div>

                <!-- Headline -->
                <h1 class="reveal text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6 text-accent-gradient" data-delay="100">
    Creating the Best Accounting<br>Solution.
</h1>

                <!-- Subheadline -->
                <p class="reveal text-lg text-[var(--text-secondary)] mb-8 max-w-lg mx-auto lg:mx-0" data-delay="200">
    Ascension Accounting Specialises in a range of accounting services, providing exceptional support. We manage your books so you can focus less on worries and more on living. Our accounting firm operates entirely online.
</p>

                <!-- CTA Buttons -->
                <div class="reveal flex flex-wrap gap-4 justify-center lg:justify-start mb-12" data-delay="300">
                    <button type="button" class="btn-primary text-base py-3 px-8" data-open-consultancy>
                       Book For Consultancy
                        <svg class="inline-block ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </button>
                    <a class="btn-secondary text-base py-3 px-8" href="{{ route('contact') }}">
                        <i class="fa-solid fa-phone"></i>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Contact Us
                    </a>
                </div>

                <!-- Trust Section -->
                <div class="reveal flex flex-col sm:flex-row items-center gap-6 justify-center lg:justify-start" data-delay="400">
                    <div class="avatar-stack">
                        <div class="avatar bg-gradient-to-br from-blue-500 to-purple-600"></div>
                        <div class="avatar bg-gradient-to-br from-blue-400 to-cyan-500"></div>
                        <div class="avatar bg-gradient-to-br from-orange-500 to-red-600"></div>
                        <div class="avatar bg-gradient-to-br from-pink-500 to-rose-600"></div>
                        <div class="avatar bg-[var(--accent)] flex items-center justify-center text-xs font-bold text-white">+2k</div>
                    </div>
                    <div class="text-left">
                        <div class="text-sm font-bold text-[var(--text-primary)]">2,500+ Companies</div>
                        <div class="text-xs text-[var(--text-secondary)]">Trust DriveMonD worldwide</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Dashboard Mockup -->
            <div class="reveal relative hidden lg:block" data-delay="200">
                <!-- Floating Card 1 -->
                <div class="floating-card floating-card-1 w-52">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-[var(--text-secondary)]">New Booking</div>
                            <div class="text-sm font-bold text-[var(--text-primary)]">Tesla Model 3</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-[var(--text-secondary)]">5 mins ago</span>
                        <span class="text-sm font-bold text-[var(--accent-dark)]">$450</span>
                    </div>
                </div>

                <!-- Main Dashboard Image (Accounting/Tax themed) -->
                <div class="dashboard-mockup">
                    <div class="mockup-inner p-1">
                        <img 
                            src="{{ asset('WhatsApp Image 2026-04-01 at 15.31.11.jpeg') }}" 
                            alt="Ascension Accounting" 
                            class="rounded-2xl w-full h-auto"
                        >
                    </div>
                </div>

                <!-- Floating Card 2 -->
                
                    

               
        </div>
    </div>
</section>


 <!-- SERVICES SECTION -->
<section id="services" class="py-10 bg-[aliceblue]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(11,103,144,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-wider text-[var(--accent-dark)]">What We Do</span>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-4 mb-4">
    We provide the best services
</h2>

<p class="text-gray-600 max-w-4xl mx-auto mb-12 leading-relaxed">
    We handle your financial, accounting and taxation needs so you can focus on growing your core business. Trust our local team of accounting experts to guide and support your business operations through the preparation and filing of company tax returns, maintaining company accounts and the provision of treasury services.
</p>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            
           @foreach($services->where('status', 'enable') as $service)
            <div class="bg-white border border-black/10 rounded-2xl p-8 shadow-sm hover:shadow-xl transition duration-300 group text-center">
                
                <div class="mx-auto w-20 h-20 border border-[var(--accent)] bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-[var(--accent)] transition duration-300">

                @if($service->logo)
                    <img src="{{ \App\Support\Media::url($service->logo) }}" alt="{{ $service->service_name }} logo" class="w-full h-full object-contain p-3">
                @else
                    <span class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">No Logo</span>
                @endif
                
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">
                    {{ $service->service_name  }}
                </h3>

                <p class="text-gray-600 leading-relaxed text-center">
                    {{ $service->description }}
                </p>

            </div>
            @endforeach
            <!-- Card Container - Added 'group' class for hover effect -->
    <!-- Card Container -->
   <div class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden max-w-sm w-full text-center p-10">
        
    <!-- Top Icon Section -->
    <div class="mx-auto w-20 h-20 bg-[#F0F8FF] rounded-2xl flex items-center justify-center mb-6 overflow-hidden border border-[#0B6790] group-hover:bg-[#0B6790] transition-all duration-300">
        
        <!-- SVG Icon -->
        <svg class="w-14 h-14" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            
            <path class="fill-slate-800" d="M16 8C16 6.89543 16.8954 6 18 6H46C47.1046 6 48 6.89543 48 8V56C48 57.1046 47.1046 58 46 58H18C16.8954 58 16 57.1046 16 56V8Z"/>
            <path class="fill-white" d="M18 8H46V56H18V8Z"/>

            <path class="fill-slate-700" d="M24 20H40V24H24V20Z"/>
            <path class="fill-slate-500" d="M24 28H36V32H24V28Z"/>
            <path class="fill-slate-500" d="M24 36H38V40H24V36Z"/>
            
            <path class="fill-teal-700" d="M42 40V50H26V40L30 36V32H38V36L42 40Z"/>
            
            <path class="fill-teal-900" d="M31 43H35V50H31V43Z"/>
            
            <path class="fill-white" d="M27 41H30V44H27V41Z"/>
            <path class="fill-white" d="M36 41H39V44H36V41Z"/>
            
            <circle class="fill-orange-500" cx="48" cy="16" r="8"/>
            <circle class="fill-yellow-400" cx="48" cy="16" r="5"/>
            <path class="stroke-white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M46 16L47.5 17.5L50.5 14.5"/>
            
            <path class="fill-gray-200" d="M40 6L48 14H40V6Z"/>
        </svg>
    </div>

    <!-- Title -->
    <h3 class="text-xl font-bold text-gray-800 mb-4 tracking-tight">
        Company Registration
    </h3>

    <!-- Description -->
    <p class="text-gray-600 text-base leading-relaxed">
        Ascension Accounting: Your Partner in Business Success At Ascension Accounting, 
        we are committed to supporting your business journey from inception to growth. 
        We are excited to offer company registration services to our accounting clients,
         providing a comprehensive, seamless experience. Why Choose Ascension Accounting for
    </p>

</div>
  <div class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden max-w-sm w-full text-center p-10">
    
    <!-- Icon Box -->
    <div class="mx-auto w-20 h-20 bg-[#F0F8FF] rounded-2xl flex items-center justify-center mb-6 overflow-hidden border border-[#0B6790] group-hover:bg-[#0B6790] transition-all duration-300">
        
        <svg class="w-14 h-14" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            
            <!-- Briefcase Icon -->
            <rect x="12" y="20" width="40" height="28" rx="4" fill="#1e293b"/>
            <rect x="20" y="14" width="24" height="10" rx="2" fill="#0f766e"/>
            
            <!-- Handle -->
            <rect x="28" y="10" width="8" height="4" rx="1" fill="#334155"/>
            
            <!-- Inner Lines -->
            <rect x="16" y="28" width="32" height="2" fill="#cbd5f5"/>
            <rect x="16" y="34" width="24" height="2" fill="#cbd5f5"/>

        </svg>
    </div>

    <!-- Title -->
    <h3 class="text-xl font-bold text-gray-800 mb-4 tracking-tight">
        Consulting Services
    </h3>

    <!-- Description -->
    <p class="text-gray-600 text-base leading-relaxed">
        Ascension Accounting offers a comprehensive range of services to all our clients. 
        We are an accounting firm based in Sydney, Australia. Australia serving clients in Australia.
        Consulting Services We can help your business identify areas negatively affecting profitability 
        and growth and develop solutions that


    </p>

</div>
        </div>
    </div>
</section>


<!-- WHY CHOOSE US SECTION -->
<section id="why-choose-us" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-80 h-80 bg-emerald-100/50 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-sky-100/60 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-[0.95fr_1.05fr] gap-12 items-center">
            <div class="relative">
                <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-[2rem] bg-[var(--accent-dark)]/15"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-slate-100 shadow-2xl">
                    <img src="{{ asset('Frontend/whychoose/2-1.jpg') }}"
                         alt="Why Choose Ascension Accounting"
                         class="w-full h-full object-cover">
                </div>

                <div class="absolute left-4 right-4 bottom-4 rounded-3xl bg-slate-950/70 p-5 text-white backdrop-blur-md">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">Why Choose Us</p>
                    <p class="mt-2 text-2xl font-bold leading-tight">Bringing accounting solutions and ideas</p>
                    <p class="mt-2 text-sm text-slate-200">Reliable, compliant, and forward-thinking support for businesses and individuals across Australia.</p>
                </div>
            </div>

            <div>
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(11,103,144,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                    Why Choose Us
                </span>
                <h2 class="mt-5 text-4xl md:text-5xl font-extrabold leading-tight text-[var(--text-primary)]">
                    Bringing accounting <span class="text-accent-gradient">solutions and ideas</span>
                </h2>
                <p class="mt-5 text-base md:text-lg leading-8 text-[var(--text-secondary)]">
                    As a registered tax agent, we are recognized by the Australian Taxation Office (ATO), ensuring your clients receive reliable and compliant tax advice, tailored support, and practical financial guidance that helps them move toward their goals with confidence.
                </p>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-[var(--accent-dark)]">
                                <i class="fas fa-file-signature text-xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">TPB Registered</h3>
                        </div>
                        <p class="text-sm leading-7 text-slate-600">Trusted tax services with compliance-focused advice backed by recognised professional registration.</p>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                                <i class="fas fa-user-check text-xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">Tailored Service</h3>
                        </div>
                        <p class="text-sm leading-7 text-slate-600">Every client gets support shaped around their unique needs, priorities, and financial objectives.</p>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                <i class="fas fa-lightbulb text-xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">Proactive Advice</h3>
                        </div>
                        <p class="text-sm leading-7 text-slate-600">We keep clients informed on regulations, tax strategies, and planning opportunities that matter.</p>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-rose-700">
                                <i class="fas fa-chart-line text-xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">Future Ready</h3>
                        </div>
                        <p class="text-sm leading-7 text-slate-600">We stay ahead of industry trends and adapt services to meet changing business needs.</p>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-100 text-cyan-700">
                                <i class="fas fa-handshake text-xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">Ethical & Trusted</h3>
                        </div>
                        <p class="text-sm leading-7 text-slate-600">High ethical standards build lasting trust, credibility, and confidence in every engagement.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ABOUT SECTION -->
<section id="about" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team Meeting" class="rounded-2xl shadow-2xl w-full">
                <div class="absolute -bottom-8 -right-8 bg-[var(--accent-dark)] text-white p-6 rounded-xl shadow-xl hidden md:block">
                    <p class="text-4xl font-bold">10+</p>
                    <p class="text-sm opacity-90">Years Experience</p>
                </div>
            </div>
            <div>
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(11,103,144,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-wider text-[var(--accent-dark)]">About Us</span>
                <h2 class="mt-2 mb-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-[var(--text-primary)]">
                    We <span class="text-accent-gradient">execute
                    </span> our ideas from the start to finish.
                </h2>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Our firm provides tailored solutions that meet the unique needs of each client, ensuring personalized attention and customized strategies. With a solid background in accounting and tax services, our firm brings a wealth of knowledge and experience, ensuring clients receive accurate and reliable advice.
                </p>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Our firm prioritizes the client's interests, focusing on building long-term relationships based on trust and transparency. We stay up-to-date with the latest industry trends and technologies, offering innovative solutions that help clients streamline their processes and improve efficiency.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">150+</h4>
                        <p class="text-gray-500 text-sm">Happy Clients</p>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">100%</h4>
                        <p class="text-gray-500 text-sm">Online Secure</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- TESTIMONIAL SECTION -->
@if(($testimonial ?? collect())->where('is_active', true)->count() > 0)
<section class="py-2 bg-[var(--bg-secondary)]">
    <div class="max-w-7xl mx-auto px-6 ">
        <div class="text-center mb-12">
            <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(11,103,144,0.12)] px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Testimonials</span>
            <h2 class="mt-4 text-3xl md:text-4xl font-extrabold text-slate-950">What our clients say</h2>
            <p class="mt-3 text-sm md:text-base text-slate-600 max-w-3xl mx-auto">Real stories from businesses and individuals who trust Ascension Accounting.</p>
        </div>

        <div 
            x-data="{
                index: 0,
                perPage: 3,
                total: 0,
                timer: null,
                init() {
                    const width = window.innerWidth;
                    this.perPage = width < 768 ? 1 : (width < 1024 ? 2 : 3);
                    this.total = this.$refs.track ? this.$refs.track.children.length : 0;
                    this.startAuto();
                    window.addEventListener('resize', () => {
                        const w = window.innerWidth;
                        this.perPage = w < 768 ? 1 : (w < 1024 ? 2 : 3);
                        if (this.index > this.maxIndex()) this.index = this.maxIndex();
                    });
                },
                maxIndex() {
                    return Math.max(0, this.total - this.perPage);
                },
                startAuto() {
                    if (this.timer) clearInterval(this.timer);
                    this.timer = setInterval(() => this.next(), 4000);
                },
                stopAuto() {
                    if (this.timer) clearInterval(this.timer);
                    this.timer = null;
                },
                next() {
                    const max = this.maxIndex();
                    this.index = this.index >= max ? 0 : this.index + 1;
                },
                prev() {
                    this.index = Math.max(this.index - 1, 0);
                }
            }"
            class="relative"
            @mouseenter="stopAuto"
            @mouseleave="startAuto"
        >
            <button type="button" @click="prev" class="inline-flex items-center justify-center absolute -left-4 top-1/2 -translate-y-1/2 h-11 w-11 rounded-full border border-slate-200 bg-white text-slate-600 shadow-lg hover:text-slate-900 z-20">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" @click="next" class="inline-flex items-center justify-center absolute -right-4 top-1/2 -translate-y-1/2 h-11 w-11 rounded-full border border-slate-200 bg-white text-slate-600 shadow-lg hover:text-slate-900 z-20">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="overflow-hidden">
                <div 
                    x-ref="track"
                    class="flex gap-8 transition-transform duration-500"
                    :style="`transform: translateX(-${index * (100 / perPage)}%);`"
                >
                    @forelse(($testimonial ?? collect())->where('is_active', true) as $item)
                        <div class="min-w-full md:min-w-[calc(50%-16px)] lg:min-w-[calc(33.333%-21.333px)] rounded-3xl border border-slate-200 bg-white p-7 shadow-lg shadow-slate-200/40 transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                            <div class="flex items-center gap-4">
                                <div class="h-14 w-14 overflow-hidden rounded-full bg-slate-100">
                                    @if($item->avatar)
                                        <img src="{{ \App\Support\Media::url($item->avatar) }}" alt="{{ $item->name }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">{{ $item->name }}</h3>
                                    <p class="text-sm text-slate-500">{{ $item->position }}</p>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center gap-1 text-amber-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star{{ $i <= (int) $item->rating ? '' : '-o' }}"></i>
                                @endfor
                            </div>

                            <p class="mt-4 text-sm leading-7 text-slate-600">
                                {{ $item->review }}
                            </p>
                        </div>
                    @empty
                        <div class="min-w-full rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600">
                            No testimonials available right now.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-8 flex items-center justify-center gap-2">
                <template x-for="i in Math.max(1, total - perPage + 1)" :key="i">
                    <button type="button" @click="index = i - 1" class="h-2.5 w-2.5 rounded-full" :class="index === (i - 1) ? 'bg-[var(--accent)]' : 'bg-slate-300'"></button>
                </template>
            </div>
        </div>
    </div>
</section>
@endif

<!-- CONTACT CTA SECTION -->
<section class="py-6 bg-white">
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
@push('script')
@endpush
