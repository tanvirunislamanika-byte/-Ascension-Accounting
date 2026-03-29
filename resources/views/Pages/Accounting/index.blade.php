@extends('layouts.app')
@section('title', 'Buying And Selling A Business')
@section('app-content')

    <section class="relative overflow-hidden py-10 pt-28 md:pt-32 lg:pt-36">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80"
                 alt="Buying and selling a business"
                 class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 bg-white/88"></div>
        <div class="absolute top-0 right-0 h-96 w-96 rounded-full bg-emerald-100/40 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-sky-100/50 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-white">
                        Buying And Selling A Business
                    </span>
                    <h1 class="mt-5 text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Make business transactions <span class="text-[var(--accent)]">structured, informed, and secure</span>
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-white/90">
                        Ascension Accounting offers comprehensive support for clients buying or selling a business, with practical guidance on structure, documentation, taxation, and financial planning.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4 text-sm font-semibold text-white/90">
                        <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2">Home</span>
                        <span class="text-white/60">/</span>
                        <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white">Buying And Selling A Business</span>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                            <h3 class="text-2xl font-bold text-[var(--text-primary)]">Structured</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Set up the transaction properly from the beginning.</p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                            <h3 class="text-2xl font-bold text-[var(--text-primary)]">Protected</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Understand legal, tax, and confidentiality issues clearly.</p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                            <h3 class="text-2xl font-bold text-[var(--text-primary)]">Prepared</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Review documents, pricing, and risks before closing a deal.</p>
                        </div>
                    </div>
                </div>

                <div class="relative floating-image-soft">
                    <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-[2rem] bg-[var(--accent-dark)]/15"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-slate-100 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80"
                             alt="Business acquisition advisory"
                             class="h-full w-full object-cover">
                    </div>

                    <div class="absolute -bottom-6 right-6 rounded-3xl bg-white/95 px-6 py-5 shadow-xl backdrop-blur-sm">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Sydney Based Support</p>
                        <p class="mt-2 text-2xl font-bold text-[var(--text-primary)]">Advice for buyers and sellers across Australia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                    Overview
                </span>
                <h2 class="mt-5 text-3xl font-extrabold text-[var(--text-primary)] md:text-4xl">
                    Guidance from planning to completion
                </h2>
                <p class="mt-5 text-base leading-8 text-slate-600 md:text-lg">
                    Buying or selling a business is a complex process. Proper structure, clear documentation, and a full understanding of financial and tax consequences are essential to protecting your position.
                </p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-[var(--accent-dark)]">
                            <i class="fas fa-sitemap text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-[var(--text-primary)]">Why proper structuring matters</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Structuring the purchase or sale of a business correctly is one of the most critical parts of the process. It shapes the legal, financial, and tax outcome for both sides.
                    </p>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Our team helps guide clients through the process with practical support and experience so major decisions are made with clarity.
                    </p>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                            <i class="fas fa-list-check text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-[var(--text-primary)]">What the process involves</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Business acquisition and sale involve more than price negotiation. They also require financial statements, sales documents, legal review, employee considerations, and a clear understanding of how money is generated.
                    </p>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        A detailed process helps both buyers and sellers move from the opening stage to final completion with fewer surprises.
                    </p>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                            <i class="fas fa-handshake-angle text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-[var(--text-primary)]">How we support clients</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Ascension Accounting provides professional and ethical accounting and taxation services designed to refine your needs and develop a stronger accounting or tax plan.
                    </p>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Whether you are buying or selling, we help build a practical path forward for your personal or business finances.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-white py-24">
        <div class="absolute top-0 right-0 h-72 w-72 rounded-full bg-sky-100/50 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-64 w-64 rounded-full bg-emerald-100/50 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[0.95fr_1.05fr]">
                <div>
                    <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                        Key Considerations
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold leading-tight text-[var(--text-primary)] md:text-4xl">
                        Important points buyers and sellers should review carefully
                    </h2>
                    <p class="mt-5 text-base leading-8 text-slate-600 md:text-lg">
                        A successful business transaction depends on understanding the risks, terms, and obligations before agreeing to a deal.
                    </p>

                    <div class="mt-8 rounded-[2rem] border border-slate-200 bg-slate-50 p-7">
                        <h3 class="text-xl font-bold text-[var(--text-primary)]">For sellers</h3>
                        <ul class="mt-5 space-y-4 text-sm leading-7 text-slate-600">
                            <li>Decide clearly whether you want to sell the business or continue operating it.</li>
                            <li>Prepare financial statements and sales documents that show strengths and weaknesses honestly.</li>
                            <li>Explain how revenue is generated and how the sale will be handled.</li>
                            <li>Consider confidentiality agreements before sharing sensitive business details.</li>
                            <li>Maintain a strong brand and reputation to improve marketability.</li>
                        </ul>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-7 shadow-sm">
                        <h3 class="text-xl font-bold text-[var(--text-primary)]">For buyers</h3>
                        <ul class="mt-5 space-y-4 text-sm leading-7 text-slate-600">
                            <li>Review legal terms carefully and work with an attorney to protect your interests.</li>
                            <li>Understand the clauses in sale documents before signing any agreement.</li>
                            <li>Decide whether existing employees will be retained after the transaction.</li>
                            <li>Assess whether the asking price is reasonable based on the business position and risks.</li>
                            <li>Be aware of legal and tax implications before committing to the purchase.</li>
                        </ul>
                    </div>

                    <div class="rounded-[2rem] border border-slate-200 bg-[linear-gradient(135deg,rgba(16,185,129,0.10),rgba(14,165,233,0.10))] p-7 shadow-sm">
                        <h3 class="text-xl font-bold text-[var(--text-primary)]">Financial and tax awareness</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-700">
                            Buyers and sellers should both understand the tax consequences of the transaction. Negotiation should be guided by realistic pricing, financial capacity, and a full view of the legal obligations connected to the sale.
                        </p>
                        <p class="mt-4 text-sm leading-7 text-slate-700">
                            Once the agreement is close to completion, careful review of payment terms, taxes, and final value becomes essential to avoid costly mistakes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-[var(--accent-dark)] bg-[rgba(16,185,129,0.12)] px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">
                    Process Steps
                </span>
                <h2 class="mt-5 text-3xl font-extrabold text-[var(--text-primary)] md:text-4xl">
                    A simple path through a complex transaction
                </h2>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-8 md:grid-cols-4">
                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-xl font-bold text-[var(--accent-dark)]">01</div>
                        <h3 class="pt-3 text-xl font-bold text-[var(--text-primary)]">Initial decision</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Decide whether to sell, buy, or keep the business, and clarify the desired outcome before moving forward.
                    </p>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-xl font-bold text-sky-700">02</div>
                        <h3 class="pt-3 text-xl font-bold text-[var(--text-primary)]">Document review</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Prepare or inspect financial statements, sales records, legal terms, and supporting documents carefully.
                    </p>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-xl font-bold text-amber-700">03</div>
                        <h3 class="pt-3 text-xl font-bold text-[var(--text-primary)]">Negotiation</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Discuss price, tax impact, confidentiality, payment terms, employee matters, and the final structure of the deal.
                    </p>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-xl font-bold text-rose-700">04</div>
                        <h3 class="pt-3 text-xl font-bold text-[var(--text-primary)]">Completion</h3>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Finalize the agreement with confidence once legal, financial, and taxation requirements have been reviewed properly.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="mx-auto max-w-[100rem] px-3 sm:px-4 lg:px-6">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-[#0C4A6E] via-[#075985] to-sky-700 px-6 py-16 text-center shadow-2xl shadow-sky-100/80 md:px-12 md:py-18 lg:px-24 lg:py-20">
                <div class="absolute top-0 right-0 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>

                <div class="relative z-10 mx-auto max-w-7xl">
                    <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-100">
                        Contact With Us
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold leading-tight text-white md:text-5xl">
                        We are here to answer your questions 24/7
                    </h2>
                    <p class="mt-4 text-lg font-medium text-sky-100 md:text-xl">
                        Need for accounting solution services
                    </p>

                    <div class="mt-10">
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white px-10 py-4 text-lg font-bold text-sky-700 shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-sky-50">
                            Contact With Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
