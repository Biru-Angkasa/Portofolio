<header class="sticky top-0 z-40 border-b border-line bg-paper">
    <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-x-4 px-4 py-3.5 sm:gap-x-6 sm:px-5 md:px-8 lg:py-5">
        <a href="{{ $homeRoute }}#beranda" class="text-lg font-semibold tracking-tight text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:text-xl">{{ $portfolio['name'] }}</a>

        <div class="flex items-center gap-2 lg:hidden">
            <div class="inline-flex items-center rounded-full border border-line bg-wash p-0.5 text-[11px] font-semibold sm:text-xs" role="group" aria-label="{{ __('portfolio.language_switcher_aria') }}" data-language-switcher>
                <a
                    href="{{ $localeSwitchUrls['id'] }}"
                    hreflang="id"
                    @if ($locale === 'id') aria-current="page" @endif
                    @class([
                        'rounded-full px-2 py-0.5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent sm:px-2.5 sm:py-1',
                        'bg-accent text-white shadow-xs' => $locale === 'id',
                        'text-soft hover:text-accent' => $locale !== 'id',
                    ])
                >ID</a>
                <a
                    href="{{ $localeSwitchUrls['en'] }}"
                    hreflang="en"
                    @if ($locale === 'en') aria-current="page" @endif
                    @class([
                        'rounded-full px-2 py-0.5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent sm:px-2.5 sm:py-1',
                        'bg-accent text-white shadow-xs' => $locale === 'en',
                        'text-soft hover:text-accent' => $locale !== 'en',
                    ])
                >EN</a>
            </div>
            <button type="button" class="rounded-xl border border-line px-3 py-1.5 text-xs font-medium focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:px-4 sm:py-2 sm:text-sm" data-menu-toggle aria-expanded="false" aria-controls="site-nav">{{ __('portfolio.menu') }}</button>
        </div>

        <nav id="site-nav" data-menu class="basis-full flex-col gap-1 pt-4 lg:basis-auto lg:flex-row lg:items-center lg:gap-5 lg:pt-0" aria-label="{{ __('portfolio.nav_aria') }}">
            @foreach ($navigation as $key => $menu)
                <a href="{{ $homeRoute }}#{{ $key === 'portofolio' ? 'bukti' : $key }}" class="rounded-lg px-2 py-2 text-sm font-medium text-soft transition-colors hover:bg-wash hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">{{ $menu['label'] }}</a>
            @endforeach

            <span class="hidden h-4 w-px bg-line lg:block" aria-hidden="true"></span>

            <div class="hidden items-center rounded-full border border-line bg-wash p-0.5 text-xs font-semibold lg:inline-flex" role="group" aria-label="{{ __('portfolio.language_switcher_aria') }}" data-language-switcher>
                <a
                    href="{{ $localeSwitchUrls['id'] }}"
                    hreflang="id"
                    @if ($locale === 'id') aria-current="page" @endif
                    @class([
                        'rounded-full px-2.5 py-1 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
                        'bg-accent text-white shadow-xs' => $locale === 'id',
                        'text-soft hover:text-accent' => $locale !== 'id',
                    ])
                >ID</a>
                <a
                    href="{{ $localeSwitchUrls['en'] }}"
                    hreflang="en"
                    @if ($locale === 'en') aria-current="page" @endif
                    @class([
                        'rounded-full px-2.5 py-1 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
                        'bg-accent text-white shadow-xs' => $locale === 'en',
                        'text-soft hover:text-accent' => $locale !== 'en',
                    ])
                >EN</a>
            </div>
        </nav>
    </div>
</header>
