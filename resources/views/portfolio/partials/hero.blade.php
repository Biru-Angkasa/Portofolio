<section id="beranda" data-parallax-scene>
    <svg class="portfolio-threads" data-threads-still data-parallax-speed="0.16" viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true">
        <path d="M-40 190 C 380 -110, 640 700, 970 230 S 1290 60, 1480 200" />
        <path d="M-40 216 C 380 -80, 640 730, 970 256 S 1290 86, 1480 226" />
        <path d="M-40 242 C 380 -50, 640 760, 970 282 S 1290 112, 1480 252" />
        <path d="M-40 268 C 380 -20, 640 790, 970 308 S 1290 138, 1480 278" />
        <path d="M-40 294 C 380 10, 640 820, 970 334 S 1290 164, 1480 304" />
        <path d="M-40 320 C 380 40, 640 850, 970 360 S 1290 190, 1480 330" />
    </svg>
    <canvas class="portfolio-threads" data-threads hidden aria-hidden="true"></canvas>
    <div class="mx-auto grid w-full max-w-7xl items-center gap-8 px-5 pt-5 pb-10 sm:gap-12 md:px-8 md:pt-8 md:pb-16 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:gap-20 lg:pt-10">
        <div class="hero-copy flex flex-col items-start gap-4 sm:gap-6">
            <p class="text-sm font-medium text-accent sm:text-lg">{{ $portfolio['greeting'] }}</p>
            <h1 class="text-[clamp(2.5rem,9vw,6rem)] leading-[1.02] font-semibold tracking-[-0.055em]"><span data-tech-text>{{ $portfolio['name'] }}</span><span class="text-accent">.</span></h1>
            <div class="flex max-w-full flex-col gap-3 sm:gap-4">
                <p class="max-w-xl text-lg leading-snug font-medium text-accent sm:text-2xl">{{ $portfolio['role'] }}</p>
                @if ($portfolio['skills'] !== [])
                    <div class="hero-focus" data-rotating>
                        <span class="hero-focus-label">{{ __('portfolio.hero.focus_label') }}</span>
                        <span class="sr-only">{{ implode(', ', array_column(array_slice($portfolio['skills'], 0, 3), 'name')) }}</span>
                        <span class="rotating-text" aria-hidden="true">
                            @foreach (array_slice($portfolio['skills'], 0, 3) as $skill)
                                <span class="rotating-word {{ $loop->first ? 'is-active' : '' }}" data-rotating-word>{{ $skill['name'] }}</span>
                            @endforeach
                        </span>
                    </div>
                @endif
            </div>
            <p class="max-w-lg text-sm leading-7 text-soft sm:text-base sm:leading-8">{{ $portfolio['lead'] }}</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-3 pt-1 sm:gap-x-7 sm:gap-y-5 sm:pt-2">
                <a href="#kontak" class="portfolio-button px-5 py-2.5 text-xs sm:px-6 sm:py-3.5 sm:text-sm" data-magnet>{{ __('portfolio.hero.contact_cta') }} <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 sm:size-4"><path d="M7 17 17 7M7 7h10v10" /></svg></a>
                <a href="{{ $cvRoute }}" class="inline-flex items-center gap-2 rounded-xl border border-accent px-4 py-2.5 text-xs font-semibold text-accent transition-colors hover:bg-wash focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:gap-3 sm:px-5 sm:py-3 sm:text-sm" download>{{ __('portfolio.hero.download_cv') }} <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 sm:size-4"><path d="M12 3v12m-5-5 5 5 5-5M5 17v4h14v-4" /></svg></a>
                <a href="#tentang" class="inline-flex items-center gap-2 text-xs font-medium text-ink transition-colors hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:gap-3 sm:text-sm">{{ __('portfolio.hero.explore_more') }} <span aria-hidden="true">↓</span></a>
            </div>
        </div>
        <div class="portfolio-portrait relative mx-auto w-full max-w-[15.5rem] sm:max-w-xs lg:max-w-md" data-depth>
            <div class="absolute inset-4 rounded-full bg-[#e6eef9] sm:inset-6" data-parallax-speed="0.09" aria-hidden="true"></div>
            <div class="profile-photo-shape relative flex aspect-square items-center justify-center overflow-hidden border-[8px] border-paper bg-accent sm:border-[12px]" data-parallax-speed="-0.04">
                @if ($profile->photo_path)
                    <img src="{{ $profile->photoUrl() }}" alt="{{ $profile->photo_alt }}" class="h-full w-full object-cover">
                @else
                    <span class="text-[5rem] font-semibold tracking-[-0.08em] text-white sm:text-[9rem]" aria-label="{{ __('portfolio.hero.monogram_aria', ['name' => $portfolio['name']]) }}">{{ $portfolio['monogram'] }}</span>
                @endif
            </div>
            <p class="absolute right-0 bottom-3 max-w-[88%] rounded-xl border border-line bg-paper px-3.5 py-2 text-[11px] font-medium text-accent shadow-sm sm:right-1 sm:bottom-8 sm:rounded-2xl sm:px-5 sm:py-4 sm:text-xs" data-parallax-speed="-0.11">{{ $portfolio['location'] }}</p>
        </div>
    </div>
    @if ($portfolio['highlights'] !== [])
        <aside class="mx-auto grid w-full max-w-7xl gap-3 px-5 pb-10 sm:grid-cols-2 sm:gap-5 sm:pb-14 md:px-8 lg:grid-cols-3 lg:pb-20" aria-label="{{ __('portfolio.hero.highlights_aria') }}">
            @foreach ($portfolio['highlights'] as $highlight)
                <div class="flex items-center gap-4 rounded-2xl bg-wash px-4 py-3.5 sm:gap-5 sm:px-6 sm:py-5">
                    <p class="text-2xl font-semibold tracking-tight text-accent sm:text-4xl">{{ $highlight['value'] }}</p>
                    <div class="flex flex-col gap-0.5 sm:gap-1"><p class="text-xs font-semibold sm:text-sm">{{ $highlight['label'] }}</p><p class="text-[11px] text-soft sm:text-xs">{{ $highlight['context'] }}</p></div>
                </div>
            @endforeach
        </aside>
    @endif
</section>
