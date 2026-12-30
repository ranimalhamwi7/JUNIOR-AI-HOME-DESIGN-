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
                    An architectural consultancy and AI-powered renovation platform uniting spatial visualization, material curation, cost estimation, vetted contracting studios, and licensed structural engineers.
                </p>

                <div class="flex items-center gap-2.5 pt-1 text-xs font-medium tracking-wider uppercase text-[#B28C67]">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#B28C67]"></span>
                    <span>Unified Architectural Intelligence</span>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                    Platform
                </h3>
                <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-[#B28C67]">Home</a></li>
                    <li>
                        <a href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}"
                            class="transition-colors hover:text-[#B28C67]">Services</a>
                    </li>
                    <li><a href="{{ url('/#services') }}" class="transition-colors hover:text-[#B28C67]">Companies</a></li>
                    <li><a href="{{ url('/#services') }}" class="transition-colors hover:text-[#B28C67]">Engineers</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                    Consultancy Suite
                </h3>
                <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                    <li>AI Spatial &amp; Interior Visualization</li>
                    <li>Parametric Renovation Costing</li>
                    <li>Verified Contractor Tenders</li>
                    <li>Licensed Engineer Advisory</li>
                </ul>
            </div>

            @if (Route::has('login') || Route::has('register'))
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                        Client &amp; Partner Access
                    </h3>
                    <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                        @if (Route::has('login'))
                            <li><a href="{{ route('login') }}" class="transition-colors hover:text-[#B28C67]">Sign In to Portal</a></li>
                        @endif
                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}" class="transition-colors hover:text-[#B28C67]">Create Residence Brief</a></li>
                            <li>
                                <a href="{{ route('register', ['role' => 'company']) }}"
                                    class="transition-colors hover:text-[#B28C67]">Partner Accreditation</a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-[#D8CEC0] pt-8 text-xs text-[#2D2A26]/65 sm:flex-row">
            <p>&copy; {{ date('Y') }} ARCHORA Architectural Platform. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="#footer" class="transition-colors hover:text-[#2D2A26]">Privacy Policy</a>
                <a href="#footer" class="transition-colors hover:text-[#2D2A26]">Terms of Engagement</a>
                <span class="text-[#B28C67]">12-Column Grid · Design System v1</span>
            </div>
        </div>
    </div>
</footer>
