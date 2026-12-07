@extends('layouts.public')
@section('title', 'Services — SEO, WordPress, Web Design & Development | ShahzadLabs')
@section('meta_title', 'Services — SEO, WordPress, Web Design & Development | ShahzadLabs')
@section('meta_description', 'Explore ShahzadLabs services: Technical & On-Page SEO, WordPress Website Development, Modern Web Design & UI/UX, and Full-Stack Web Development.')

@push('schema')
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://shahzadlabs.com" },
        { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://shahzadlabs.com/services" }
    ]
}
</script>
@endverbatim
@endpush

@section('content')
    {{-- Hero Header --}}
    <section class="relative pt-32 pb-16 overflow-hidden border-b border-white/[0.06]">
        <div class="absolute inset-0 bg-hero-pattern opacity-60"></div>
        <div class="absolute top-1/4 left-1/3 w-96 h-96 bg-brand-500/10 rounded-full blur-[140px]"></div>

        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/10 px-3.5 py-1.5 text-xs font-semibold text-brand-400 mb-6">
                    <span class="status-dot"></span>
                    <span>What We Deliver</span>
                </div>

                <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white tracking-tight">
                    SEO, WordPress, UI/UX &amp;
                    <span class="bg-gradient-to-r from-brand-400 via-sky-400 to-accent-400 bg-clip-text text-transparent">
                        Full-Stack Web Services
                    </span>
                </h1>
                <p class="mt-4 text-base sm:text-lg text-surface-200/60 leading-relaxed">
                    From ranking higher on Google and launching tailored WordPress business sites to designing modern interfaces and engineering full-stack web applications, ShahzadLabs delivers complete digital solutions.
                </p>
            </div>
        </div>
    </section>

    {{-- 4 Core Digital Service Pillars --}}
    <section class="py-16 sm:py-24 border-b border-white/[0.08]">
        <div class="mx-auto max-w-7xl px-6 lg:px-8 space-y-12">
            <div class="grid gap-8 lg:grid-cols-2">
                {{-- 1. SEO Services --}}
                <div id="seo-services" class="glass-card p-8 scroll-mt-24">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <span class="inline-flex items-center gap-2 rounded-full bg-accent-500/10 border border-accent-500/30 px-3 py-1 text-xs font-semibold text-accent-300">01 &bull; Search Growth</span>
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-accent-400 hover:text-accent-300">Request SEO Audit &rarr;</a>
                    </div>
                    <h2 class="font-display text-2xl font-bold text-white">SEO Services</h2>
                    <p class="mt-3 text-sm text-surface-200/65 leading-relaxed">
                        Data-driven search engine optimization designed to improve crawlability, search visibility, and qualified organic traffic.
                    </p>
                    <ul class="mt-6 grid sm:grid-cols-2 gap-3 text-xs text-surface-200/75">
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-accent-400">&#10003;</span> Keyword Research</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-accent-400">&#10003;</span> Competitor Analysis</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-accent-400">&#10003;</span> On-Page SEO</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-accent-400">&#10003;</span> Technical SEO</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-accent-400">&#10003;</span> Local SEO</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-accent-400">&#10003;</span> Content SEO</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05] sm:col-span-2"><span class="text-accent-400">&#10003;</span> Comprehensive SEO Audits &amp; Core Web Vitals</li>
                    </ul>
                </div>

                {{-- 2. WordPress Services --}}
                <div id="wordpress-services" class="glass-card p-8 scroll-mt-24">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <span class="inline-flex items-center gap-2 rounded-full bg-brand-500/10 border border-brand-500/30 px-3 py-1 text-xs font-semibold text-brand-300">02 &bull; CMS &amp; Business</span>
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-brand-400 hover:text-brand-300">Start WordPress Build &rarr;</a>
                    </div>
                    <h2 class="font-display text-2xl font-bold text-white">WordPress Services</h2>
                    <p class="mt-3 text-sm text-surface-200/65 leading-relaxed">
                        Fast, secure, and easy-to-manage WordPress websites tailored for businesses, agencies, and service providers.
                    </p>
                    <ul class="mt-6 grid sm:grid-cols-2 gap-3 text-xs text-surface-200/75">
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-brand-400">&#10003;</span> WordPress Website Development</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-brand-400">&#10003;</span> Business Websites</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-brand-400">&#10003;</span> Theme Customization</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-brand-400">&#10003;</span> Plugin Management</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-brand-400">&#10003;</span> Website Maintenance</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-brand-400">&#10003;</span> WordPress SEO Optimization</li>
                    </ul>
                </div>

                {{-- 3. Web Design & UI/UX --}}
                <div id="design-services" class="glass-card p-8 scroll-mt-24">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <span class="inline-flex items-center gap-2 rounded-full bg-sky-500/10 border border-sky-500/30 px-3 py-1 text-xs font-semibold text-sky-300">03 &bull; Design &amp; Experience</span>
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-sky-400 hover:text-sky-300">Discuss UI/UX &rarr;</a>
                    </div>
                    <h2 class="font-display text-2xl font-bold text-white">Web Design &amp; UI/UX</h2>
                    <p class="mt-3 text-sm text-surface-200/65 leading-relaxed">
                        Clean, accessible, mobile-first interfaces designed to build trust and guide visitors smoothly toward conversion.
                    </p>
                    <ul class="mt-6 grid sm:grid-cols-2 gap-3 text-xs text-surface-200/75">
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-sky-400">&#10003;</span> Modern Website Design</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-sky-400">&#10003;</span> Responsive Web Design</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-sky-400">&#10003;</span> Landing Page Design</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-sky-400">&#10003;</span> UI/UX Design</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-sky-400">&#10003;</span> Website Redesign</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-sky-400">&#10003;</span> User Experience Optimization</li>
                    </ul>
                </div>

                {{-- 4. Web Development --}}
                <div id="webdev-services" class="glass-card p-8 scroll-mt-24">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <span class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 border border-indigo-500/30 px-3 py-1 text-xs font-semibold text-indigo-300">04 &bull; Engineering</span>
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300">Request Tech Quote &rarr;</a>
                    </div>
                    <h2 class="font-display text-2xl font-bold text-white">Web Development</h2>
                    <p class="mt-3 text-sm text-surface-200/65 leading-relaxed">
                        Reliable, scalable software engineering from responsive frontends to secure Laravel backends, databases, and APIs.
                    </p>
                    <ul class="mt-6 grid sm:grid-cols-2 gap-3 text-xs text-surface-200/75">
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-indigo-400">&#10003;</span> Frontend Development</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-indigo-400">&#10003;</span> Backend Development</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-indigo-400">&#10003;</span> Full-Stack Development</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-indigo-400">&#10003;</span> Database Development</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-indigo-400">&#10003;</span> API Integration</li>
                        <li class="flex items-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 border border-white/[0.05]"><span class="text-indigo-400">&#10003;</span> Website Deployment</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Specialized Engineering Capabilities (Preserved Bento Grid) --}}
    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-semibold uppercase tracking-wider text-brand-400">Specialized Capabilities</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white">Engineering &amp; Technical Solutions</h2>
                <p class="mt-3 text-sm text-surface-200/50">Dedicated architecture, API, database, security, and maintenance capabilities.</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                
                {{-- Service 1 --}}
                <div class="glass-card p-8 flex flex-col justify-between group hover:border-brand-500/40 transition-all duration-300">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-brand-500/15 ring-1 ring-brand-500/30 text-brand-400 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white group-hover:text-brand-300 transition-colors">Custom Web Applications</h2>
                        <p class="mt-3 text-sm text-surface-200/60 leading-relaxed">
                            Bespoke software built on Laravel's battle-tested MVC architecture. Multi-tenant SaaS platforms, internal business portals, and customer dashboards.
                        </p>
                        <ul class="mt-6 space-y-2.5 text-xs text-surface-200/50">
                            <li class="flex items-center gap-2">&bull; Multi-tenant SaaS architecture</li>
                            <li class="flex items-center gap-2">&bull; Role-based access control (RBAC)</li>
                            <li class="flex items-center gap-2">&bull; Stripe / PayPal subscription billing</li>
                            <li class="flex items-center gap-2">&bull; Real-time notifications &amp; events</li>
                        </ul>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/[0.06]">
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-brand-400 hover:text-brand-300 flex items-center gap-1">Request Quote &rarr;</a>
                    </div>
                </div>

                {{-- Service 2 --}}
                <div class="glass-card p-8 flex flex-col justify-between group hover:border-accent-500/40 transition-all duration-300">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-accent-500/15 ring-1 ring-accent-500/30 text-accent-400 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white group-hover:text-accent-300 transition-colors">API Architecture &amp; Integration</h2>
                        <p class="mt-3 text-sm text-surface-200/60 leading-relaxed">
                            High-throughput RESTful APIs designed for mobile applications, third-party partners, and microservices with Sanctum or JWT authentication.
                        </p>
                        <ul class="mt-6 space-y-2.5 text-xs text-surface-200/50">
                            <li class="flex items-center gap-2">&bull; Semantic versioned endpoints</li>
                            <li class="flex items-center gap-2">&bull; Rate limiting &amp; throttling protection</li>
                            <li class="flex items-center gap-2">&bull; Interactive Swagger / OpenAPI docs</li>
                            <li class="flex items-center gap-2">&bull; Webhook listeners &amp; queue dispatch</li>
                        </ul>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/[0.06]">
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-accent-400 hover:text-accent-300 flex items-center gap-1">Request Quote &rarr;</a>
                    </div>
                </div>

                {{-- Service 3 --}}
                <div class="glass-card p-8 flex flex-col justify-between group hover:border-purple-500/40 transition-all duration-300">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-purple-500/15 ring-1 ring-purple-500/30 text-purple-400 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125v-3.75m16.5 3.75v3.75c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125v-3.75"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white group-hover:text-purple-300 transition-colors">Database Engineering &amp; Tuning</h2>
                        <p class="mt-3 text-sm text-surface-200/60 leading-relaxed">
                            Relational schema design, index strategy, slow query optimization, data normalization, and caching layers with Redis.
                        </p>
                        <ul class="mt-6 space-y-2.5 text-xs text-surface-200/50">
                            <li class="flex items-center gap-2">&bull; Schema migrations &amp; seeders</li>
                            <li class="flex items-center gap-2">&bull; Elimination of N+1 query traps</li>
                            <li class="flex items-center gap-2">&bull; Multi-table index optimization</li>
                            <li class="flex items-center gap-2">&bull; Automated backups &amp; recovery scripts</li>
                        </ul>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/[0.06]">
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-purple-400 hover:text-purple-300 flex items-center gap-1">Request Quote &rarr;</a>
                    </div>
                </div>

                {{-- Service 4 --}}
                <div class="glass-card p-8 flex flex-col justify-between group hover:border-amber-500/40 transition-all duration-300">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-amber-500/15 ring-1 ring-amber-500/30 text-amber-400 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white group-hover:text-amber-300 transition-colors">UI/UX &amp; Modern Frontend</h2>
                        <p class="mt-3 text-sm text-surface-200/60 leading-relaxed">
                            Fluid, accessible, modern interfaces built with Tailwind CSS, ES6+ JavaScript, and micro-interactions that leave a lasting impression.
                        </p>
                        <ul class="mt-6 space-y-2.5 text-xs text-surface-200/50">
                            <li class="flex items-center gap-2">&bull; Dark/Light mode color palettes</li>
                            <li class="flex items-center gap-2">&bull; Mobile-first responsive layouts</li>
                            <li class="flex items-center gap-2">&bull; Micro-animations &amp; hover physics</li>
                            <li class="flex items-center gap-2">&bull; 95+ Core Web Vitals performance</li>
                        </ul>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/[0.06]">
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-amber-400 hover:text-amber-300 flex items-center gap-1">Request Quote &rarr;</a>
                    </div>
                </div>

                {{-- Service 5 --}}
                <div class="glass-card p-8 flex flex-col justify-between group hover:border-rose-500/40 transition-all duration-300">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-rose-500/15 ring-1 ring-rose-500/30 text-rose-400 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white group-hover:text-rose-300 transition-colors">Security Auditing &amp; Hardening</h2>
                        <p class="mt-3 text-sm text-surface-200/60 leading-relaxed">
                            Comprehensive code review, dependency vulnerability patching, authentication audits, and secure deployment configurations.
                        </p>
                        <ul class="mt-6 space-y-2.5 text-xs text-surface-200/50">
                            <li class="flex items-center gap-2">&bull; OWASP Top 10 mitigation</li>
                            <li class="flex items-center gap-2">&bull; Encrypted sessions &amp; credentials</li>
                            <li class="flex items-center gap-2">&bull; Strict CORS &amp; CSP headers</li>
                            <li class="flex items-center gap-2">&bull; Penetration &amp; sanitization checks</li>
                        </ul>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/[0.06]">
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-rose-400 hover:text-rose-300 flex items-center gap-1">Request Quote &rarr;</a>
                    </div>
                </div>

                {{-- Service 6 --}}
                <div class="glass-card p-8 flex flex-col justify-between group hover:border-emerald-500/40 transition-all duration-300">
                    <div>
                        <div class="h-12 w-12 rounded-xl bg-emerald-500/15 ring-1 ring-emerald-500/30 text-emerald-400 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.67 2.67 0 0021 17.25l-5.83-5.83M3 3l6.59 6.59m0 0L7.5 11.66 9 13.16l2.07-2.07m-1.48-1.5L12 8.25 15.75 12l-1.34 1.34"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white group-hover:text-emerald-300 transition-colors">Ongoing Maintenance &amp; SLAs</h2>
                        <p class="mt-3 text-sm text-surface-200/60 leading-relaxed">
                            Proactive uptime monitoring, automated patch deployment, server health management, and rapid incident response.
                        </p>
                        <ul class="mt-6 space-y-2.5 text-xs text-surface-200/50">
                            <li class="flex items-center gap-2">&bull; 24/7 server health monitoring</li>
                            <li class="flex items-center gap-2">&bull; Framework version upgrades</li>
                            <li class="flex items-center gap-2">&bull; Automated error logging &amp; alerting</li>
                            <li class="flex items-center gap-2">&bull; Priority support turnaround</li>
                        </ul>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/[0.06]">
                        <a href="{{ route('contact.index') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 flex items-center gap-1">Request Quote &rarr;</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 5-Step Process Roadmap --}}
    <section class="border-t border-white/[0.08] bg-surface-950/70 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-semibold uppercase tracking-wider text-brand-400">Our Workflow</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white">How We Turn Ideas Into Production</h2>
                <p class="mt-3 text-sm text-surface-200/50">A structured 5-phase engineering methodology that delivers predictability and high quality.</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                <div class="glass-card p-6 relative">
                    <span class="text-3xl font-display font-extrabold text-brand-500/20">01</span>
                    <h3 class="mt-2 font-display text-base font-bold text-white">Discovery</h3>
                    <p class="mt-2 text-xs text-surface-200/50">Technical requirements scoping, user stories, architecture roadmap, and milestone definition.</p>
                </div>
                <div class="glass-card p-6 relative">
                    <span class="text-3xl font-display font-extrabold text-brand-500/20">02</span>
                    <h3 class="mt-2 font-display text-base font-bold text-white">Architecture</h3>
                    <p class="mt-2 text-xs text-surface-200/50">Database schema modeling, API contract design, UI component hierarchy, and security baseline.</p>
                </div>
                <div class="glass-card p-6 relative">
                    <span class="text-3xl font-display font-extrabold text-brand-500/20">03</span>
                    <h3 class="mt-2 font-display text-base font-bold text-white">Build &amp; Iterate</h3>
                    <p class="mt-2 text-xs text-surface-200/50">Sprint-based feature development, continuous integration, and frequent staging demos.</p>
                </div>
                <div class="glass-card p-6 relative">
                    <span class="text-3xl font-display font-extrabold text-brand-500/20">04</span>
                    <h3 class="mt-2 font-display text-base font-bold text-white">Testing</h3>
                    <p class="mt-2 text-xs text-surface-200/50">Unit testing, edge-case validation, cross-device responsiveness, and database query profiling.</p>
                </div>
                <div class="glass-card p-6 relative">
                    <span class="text-3xl font-display font-extrabold text-brand-500/20">05</span>
                    <h3 class="mt-2 font-display text-base font-bold text-white">Deploy &amp; Scale</h3>
                    <p class="mt-2 text-xs text-surface-200/50">Zero-downtime production deployment, SSL setup, automated backups, and handover training.</p>
                </div>
            </div>

            <div class="mt-16 text-center">
                <a href="{{ route('contact.index') }}" class="btn-primary !px-6 !py-3 !text-xs">Schedule a Project Consultation →</a>
            </div>
        </div>
    </section>
@endsection
