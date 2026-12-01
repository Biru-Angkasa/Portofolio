<footer class="relative overflow-hidden bg-[#0b1c33] text-white">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-300/35 to-transparent" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 85% 0%, rgba(96, 165, 250, 0.28), transparent 45%), radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 100% 100%, 26px 26px;" aria-hidden="true"></div>

    <div class="relative mx-auto w-full max-w-7xl px-5 py-10 md:px-8 md:py-16">
        <div class="grid gap-8 sm:gap-10 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)_minmax(0,0.9fr)] lg:gap-12">
            <div class="flex flex-col items-start gap-3 sm:gap-4">
                <div class="flex items-center gap-3 sm:gap-3.5">
                    <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/[0.08] text-xs font-semibold tracking-tight text-white sm:size-10 sm:text-sm" aria-hidden="true">{{ $portfolio['monogram'] }}</span>
                    <div>
                        <p class="text-lg font-semibold tracking-tight text-white sm:text-xl">{{ $portfolio['name'] }}<span class="text-sky-300">.</span></p>
                        <p class="text-[11px] font-medium text-sky-200/85 sm:text-xs">{{ $portfolio['role'] }}</p>
                    </div>
                </div>

                <p class="max-w-sm text-xs leading-6 text-slate-300 sm:text-sm sm:leading-7">
                    {{ __('portfolio.footer.tagline') }}
                </p>
            </div>

            <div class="flex flex-col items-start gap-3 sm:gap-4">
                <h2 class="text-[11px] font-semibold tracking-[0.18em] text-slate-400 uppercase">{{ __('portfolio.footer.explore') }}</h2>
                <nav aria-label="{{ __('portfolio.footer_nav_aria') }}" class="grid w-full max-w-xs grid-cols-2 gap-x-6 gap-y-2 sm:gap-y-2.5">
                    @foreach ($navigation as $key => $menu)
                        <a href="{{ $homeRoute }}#{{ $key === 'portofolio' ? 'bukti' : $key }}" class="group inline-flex items-center gap-1.5 text-xs text-slate-300 transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:text-sm">
                            <span class="h-px w-2 bg-white/25 transition-all group-hover:w-3 group-hover:bg-sky-300" aria-hidden="true"></span>
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="flex flex-col items-start gap-3 sm:gap-4">
                <h2 class="text-[11px] font-semibold tracking-[0.18em] text-slate-400 uppercase">{{ __('portfolio.footer.connect') }}</h2>
                <div class="flex flex-wrap gap-2.5">
                    @include('portfolio.partials.social-links', ['socials' => $portfolio['socials'], 'variant' => 'dark'])
                </div>
            </div>
        </div>
    </div>

    <div class="relative border-t border-white/10">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-3 px-5 py-4 text-xs text-slate-400 sm:py-5 md:px-8">
            <p>© {{ date('Y') }} {{ $portfolio['name'] }}</p>
            <a href="{{ $homeRoute }}#beranda" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-3.5 py-1.5 text-[11px] font-medium text-slate-200 transition-colors hover:border-white/35 hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:px-4 sm:text-xs">
                <span>{{ __('portfolio.footer.back_to_top') }}</span>
                <span aria-hidden="true">↑</span>
            </a>
        </div>
    </div>
</footer>
