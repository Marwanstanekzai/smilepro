<header data-site-header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 transition-shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 rounded-lg">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-brand-600 text-white shadow-sm group-hover:bg-brand-700 transition-colors" aria-hidden="true">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7.5 3.5c-2.2 0-4 1.9-4 4.4 0 2.5 1 4.8 1.9 7.6.6 2 1.2 4.5 2.4 4.5 1.1 0 1.4-2 2.2-3.7.4-.8 1.2-1.3 2-1.3s1.6.5 2 1.3c.8 1.7 1.1 3.7 2.2 3.7 1.2 0 1.8-2.5 2.4-4.5.9-2.8 1.9-5.1 1.9-7.6 0-2.5-1.8-4.4-4-4.4-1.5 0-2.6.8-3.5 1.4-.6.4-1.4.4-2 0-.9-.6-2-1.4-3.5-1.4Z"/>
                        <path d="M9.5 10.5c1.3 1.1 3.7 1.1 5 0"/>
                    </svg>
                </span>
                <span class="flex flex-col">
                    <span class="text-lg font-semibold tracking-tight text-slate-900 leading-none">SmilePro</span>
                    <span class="text-xs text-slate-500 mt-0.5">Tandartspraktijk</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-7" aria-label="Hoofdnavigatie">
                <a href="#over-ons" class="text-sm font-medium text-slate-600 hover:text-brand-700 transition-colors">Over ons</a>
                <a href="#behandelingen" class="text-sm font-medium text-slate-600 hover:text-brand-700 transition-colors">Behandelingen</a>
                <a href="#team" class="text-sm font-medium text-slate-600 hover:text-brand-700 transition-colors">Ons team</a>
                <a href="#portaal" class="text-sm font-medium text-slate-600 hover:text-brand-700 transition-colors">Patiëntportaal</a>
                <a href="#contact" class="text-sm font-medium text-slate-600 hover:text-brand-700 transition-colors">Contact</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors">
                            Mijn omgeving
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold {{ Route::has('register') ? 'text-slate-700 hover:text-brand-700' : 'bg-brand-600 text-white hover:bg-brand-700 shadow-xs' }} transition-colors">
                            Inloggen
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors shadow-xs">
                                Registreren
                            </a>
                        @endif
                    @endauth
                @else
                    <a href="#portaal" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors shadow-xs">
                        <span>Patiëntportaal</span>
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                @endif
            </div>

            <button
                type="button"
                data-mobile-menu-toggle
                class="md:hidden inline-flex items-center justify-center p-2.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600"
                aria-controls="mobile-navigation"
                aria-expanded="false"
                aria-label="Navigatiemenu openen of sluiten"
            >
                <svg data-menu-icon-open class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg data-menu-icon-close class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" data-mobile-menu class="hidden md:hidden border-t border-slate-200 bg-white">
        <nav class="px-4 py-4 space-y-1" aria-label="Mobiele navigatie">
            <a href="#over-ons" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">Over ons</a>
            <a href="#behandelingen" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">Behandelingen</a>
            <a href="#team" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">Ons team</a>
            <a href="#portaal" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">Patiëntportaal</a>
            <a href="#contact" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">Contact</a>

            <div class="pt-3 mt-3 border-t border-slate-100">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700">
                            Mijn omgeving
                        </a>
                    @else
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700 hover:bg-slate-50">
                                Inloggen
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700">
                                    Registreren
                                </a>
                            @endif
                        </div>
                    @endauth
                @else
                    <a href="#portaal" class="block w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700">
                        Naar het patiëntportaal
                    </a>
                @endif
            </div>
        </nav>
    </div>
</header>
