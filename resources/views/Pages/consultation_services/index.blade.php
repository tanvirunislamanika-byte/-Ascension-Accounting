@extends('layouts.app')
@section('app-content')

<section class="relative bg-slate-950 bg-cover bg-center" style="background-image: linear-gradient(120deg, rgba(2, 6, 23, 0.82) 0%, rgba(2, 6, 23, 0.68) 45%, rgba(2, 6, 23, 0.35) 100%), url('{{ asset('storage/uploads/service-details/1775278485_438b9-financial-advisor-768x512.jpg') }}');">
    <div class="max-w-6xl mx-auto px-6 pt-36 pb-24 min-h-[70vh] flex flex-col justify-center">
        <div class="flex flex-col gap-6">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-sky-200">Consultation Services</p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                Ascension Accounting offers a comprehensive range of services to all our clients.
            </h1>
            <p class="text-base sm:text-lg text-slate-100 leading-8 max-w-3xl">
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
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-lg shadow-slate-200/40 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775280340_ATO-Australian-Tax-Office-Representation.jpg') }}" alt="Consulting services" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Consulting Services</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    We can help your business identify areas negatively affecting profitability and growth and develop solutions
                    that are practical and technically sound. In addition to acting as a sounding board for management, we provide
                    comprehensive, flexible strategies that address the issues affecting your business.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-lg shadow-slate-200/40 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775370465_Reviews-And-Compilations.jpg') }}" alt="Reviews and compilations" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Reviews And Compilations</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    We view our role in the financial reporting process as a chance to provide constructive solutions for maximising
                    your company’s profitability and efficiency. We provide financial reporting on different degrees of assurance.
                </p>
            </div>
       
            <div class="rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775370234_Financial-Forecasts-And-Projections.jpg') }}" alt="Financial forecasts and projections" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Financial Forecasts And Projections</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Forecasting is an essential necessity when trying to effectively manage a business and drive it to a profitable position.
                    From simple projections to complex financial modeling, our experienced accountants can assist you in achieving your
                    company’s financial goals.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775280486_Tax-Preparation-And-Planning.jpg') }}" alt="Tax preparation and planning" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Tax Preparation And Planning</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    We have highly qualified Australian tax accountants with many years of experience to assist with tax planning and
                    preparation. Having an excellent tax plan and preparation forms a winning combination for our successful individual
                    and business clients. Whether you are a company, individual or partnership, our experienced staff can develop tax
                    strategies that can assist you.
                </p>
            </div>
       
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-lg shadow-slate-200/40 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775280340_ATO-Australian-Tax-Office-Representation.jpg') }}" alt="ATO representation" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">ATO (Australian Tax Office) Representation</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    With our years of experience dealing with the Australian Taxation Office, we can ensure our clients are being properly
                    represented before the tax regulators.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-lg shadow-slate-200/40 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775280189_Trusts-And-The-Preparation-Of-Tax-Returns-For-Trusts.jpg') }}" alt="Trusts and tax returns" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Trusts And The Preparation Of Tax Returns For Trusts</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Whether you are looking to set up a trust or need us to assist you in the management of a trust, our experience and
                    knowledge will assist you. We can guide you through the complex process of getting your financial affairs in order.
                </p>
            </div>
       
            <div class="rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775279742_Business-Succession-Planning.jpg') }}" alt="Business succession planning" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Business Succession Planning</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    We can assist with the effective coordination of the transition of your business to your successors, which is critical
                    to ensure its continued success once you decide to remove yourself from the company’s day-to-day operations. With our
                    experience in tax and other financial matters, we are fully qualified to address the complex issues of business
                    continuation and can assist you in developing a strategically sound plan.
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                <img src="{{ asset('storage/uploads/service-details/1775278311_Buying-And-Selling-A-Business.jpg') }}" alt="Buying and selling a business" class="h-48 w-full rounded-2xl object-cover">
                <h2 class="mt-5 text-2xl font-bold text-slate-900">Buying And Selling A Business</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Structuring the purchase or sale of a business properly is a critical step in the process of buying or selling a
                    business. Our competent staff has the experience necessary to guide you through the process.
                </p>
            </div>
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
