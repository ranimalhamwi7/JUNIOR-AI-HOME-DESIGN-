<footer id="footer" class="border-t border-[#D8CEC0] bg-[#E9E1D6]/55 text-[#2D2A26]">
    <div class="mx-auto max-w-[1440px] px-6 py-16 sm:px-10 lg:px-14">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <x-logo />
                    <span class="font-serif-editorial text-lg font-semibold tracking-[0.18em] text-[#2D2A26]">
                        ARCHORA
                    </span>
                </a>

                <p class="max-w-md text-sm leading-relaxed text-[#2D2A26]/75">
                    <span data-i18n="guest.footer.description">An architectural consultancy and AI-powered renovation platform uniting spatial visualization, material curation, cost estimation, vetted contracting studios, and licensed structural engineers.</span>
                </p>

                <div class="flex items-center gap-2.5 pt-1 text-xs font-medium tracking-wider uppercase text-[#B28C67]">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#B28C67]"></span>
                    <span data-i18n="guest.footer.tagline">Unified Architectural Intelligence</span>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                    <span data-i18n="guest.footer.platform">Platform</span>
                </h3>
                <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-[#B28C67]" data-i18n="guest.nav.home">Home</a></li>
                    <li>
                        <a href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}"
                            class="transition-colors hover:text-[#B28C67]" data-i18n="guest.nav.services">Services</a>
                    </li>
                    <li><a href="{{ url('/#services') }}" class="transition-colors hover:text-[#B28C67]" data-i18n="guest.nav.companies">Companies</a></li>
                    <li><a href="{{ url('/#services') }}" class="transition-colors hover:text-[#B28C67]" data-i18n="guest.nav.engineers">Engineers</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                    <span data-i18n="guest.footer.consultancy">Consultancy Suite</span>
                </h3>
                <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                    <li data-i18n="guest.footer.service1">AI Spatial &amp; Interior Visualization</li>
                    <li data-i18n="guest.footer.service2">Parametric Renovation Costing</li>
                    <li data-i18n="guest.footer.service3">Verified Contractor Tenders</li>
                    <li data-i18n="guest.footer.service4">Licensed Engineer Advisory</li>
                </ul>
            </div>

            @guest
                @if (Route::has('login') || Route::has('register'))
                    <div class="lg:col-span-2 space-y-4">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                            <span data-i18n="guest.footer.access">Client Access</span>
                        </h3>
                        <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                            @if (Route::has('login'))
                                <li><a href="{{ route('login') }}" class="transition-colors hover:text-[#B28C67]" data-i18n="guest.footer.signIn">Sign In to Portal</a></li>
                            @endif
                            @if (Route::has('register'))
                                <li><a href="{{ route('register') }}" class="transition-colors hover:text-[#B28C67]" data-i18n="guest.footer.createBrief">Create Residence Brief</a></li>
                            @endif
                        </ul>
                    </div>
                @endif
            @endguest
        </div>

        <div class="mt-14 border-t border-[#D8CEC0] pt-8 text-xs text-[#2D2A26]/65">
            <p><span>&copy; {{ date('Y') }} </span><span data-i18n="guest.footer.copyright">ARCHORA Architectural Platform. All rights reserved.</span></p>
        </div>
    </div>
</footer>
