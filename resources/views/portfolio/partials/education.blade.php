<section id="pendidikan" class="interactive-section border-y border-line bg-wash" data-network-background="nodes">
    <div class="mx-auto w-full max-w-7xl px-5 py-10 md:px-8 md:py-10">
        <div class="mb-7 flex flex-col gap-2.5 text-center sm:mb-10 sm:gap-4"><p class="section-label">{{ __('portfolio.education.label') }}</p><h2 class="section-title">{{ $portfolio['education_title'] }}</h2></div>
        <div class="grid gap-4 sm:gap-6 lg:grid-cols-2">
            <div class="portfolio-card p-5 md:p-8">
                <h3 class="mb-4 text-base font-semibold sm:mb-6 sm:text-lg">{{ __('portfolio.education.history_title') }}</h3>
                <ul class="flex flex-col gap-4 sm:gap-6">
                    @forelse ($portfolio['education'] as $item)
                        <li class="flex items-center justify-between gap-3 border-t border-line pt-4 sm:gap-4 sm:pt-5">
                            <div class="flex min-w-0 flex-1 flex-col gap-1 sm:gap-2"><p class="text-[11px] font-medium text-accent sm:text-xs">{{ $item['period'] }}</p><p class="text-base font-semibold tracking-tight sm:text-lg">{{ $item['institution'] }}</p><p class="text-xs text-soft sm:text-sm">{{ $item['program'] }}</p></div>
                            @if (!empty($item['logo_path']))
                                @if (!empty($item['url']))
                                    <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('portfolio.education.visit_site_aria', ['institution' => $item['institution']]) }}" class="flex size-14 shrink-0 items-center justify-center rounded-xl border border-line bg-paper p-1.5 transition-colors hover:bg-wash focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:size-20 sm:p-2 md:size-24"><img src="{{ url('/'.ltrim($item['logo_path'], '/')) }}" alt="{{ __('portfolio.education.logo_alt', ['institution' => $item['institution']]) }}" loading="lazy" class="h-full w-full object-contain"></a>
                                @else
                                    <img src="{{ url('/'.ltrim($item['logo_path'], '/')) }}" alt="{{ __('portfolio.education.logo_alt', ['institution' => $item['institution']]) }}" loading="lazy" class="size-14 shrink-0 rounded-xl border border-line bg-paper p-1.5 object-contain sm:size-20 sm:p-2 md:size-24">
                                @endif
                            @endif
                        </li>
                    @empty
                        <li class="text-sm text-soft">{{ __('portfolio.education.empty_education') }}</li>
                    @endforelse
                </ul>
            </div>
            <div class="portfolio-card p-5 md:p-8">
                <h3 class="mb-4 text-base font-semibold sm:mb-6 sm:text-lg">{{ __('portfolio.education.certifications_title') }}</h3>
                <ul class="flex flex-col gap-4 sm:gap-6">
                    @forelse ($portfolio['certifications'] as $item)
                        <li class="flex justify-between gap-4 border-t border-line pt-4 sm:gap-5 sm:pt-5"><p class="text-sm font-semibold tracking-tight sm:text-base">{{ $item['name'] }}</p><p class="shrink-0 text-[11px] text-accent sm:text-xs">{{ $item['year'] }}</p></li>
                    @empty
                        <li class="text-sm text-soft">{{ __('portfolio.education.empty_certifications') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>
