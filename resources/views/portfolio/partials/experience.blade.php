<section id="pengalaman" class="interactive-section" data-network-background="grid" data-pinned-experience>
    <div class="mx-auto grid w-full max-w-7xl items-start gap-8 px-5 py-10 sm:gap-12 md:px-8 md:py-20 lg:grid-cols-[minmax(0,0.7fr)_minmax(0,1.3fr)] lg:gap-20">
        <div class="flex flex-col items-start gap-3.5 sm:gap-5 lg:sticky lg:top-28 lg:self-start">
            <p class="section-label">{{ __('portfolio.experience.label') }}</p>
            <h2 class="section-title">{{ $portfolio['experience_title'] }}</h2>
            @if (count($portfolio['experiences']) > 1)
                <div class="hidden w-full max-w-xs flex-col gap-3 pt-4 lg:flex" data-experience-hud aria-hidden="true">
                    <div class="flex items-center justify-between text-xs font-medium">
                        <span class="text-accent" data-experience-label>{{ $portfolio['experiences'][0]['organization'] }}</span>
                        <span class="font-mono text-soft" data-experience-counter>01 / {{ str_pad((string) count($portfolio['experiences']), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="h-0.5 w-full overflow-hidden rounded-full bg-line">
                        <div class="h-full origin-left bg-accent transition-transform duration-150" data-experience-progress style="transform: scaleX(0.5)"></div>
                    </div>
                </div>
            @endif
        </div>
        <ol class="flex flex-col">
            @forelse ($portfolio['experiences'] as $experience)
                <li class="relative border-l border-line pb-8 pl-6 last:pb-0 sm:pb-12 sm:pl-10" data-experience-item data-organization="{{ $experience['organization'] }}">
                    <span class="absolute top-1 -left-[5px] size-[9px] rounded-full bg-accent ring-4 ring-wash" aria-hidden="true"></span>
                    <div class="flex flex-col gap-2 sm:gap-3">
                        <p class="text-xs font-medium text-accent">{{ $experience['period'] }}</p>
                        <h3 class="text-xl font-semibold tracking-tight sm:text-2xl">{{ $experience['organization'] }}</h3>
                        <p class="text-xs font-medium text-ink sm:text-sm">{{ $experience['role'] }}</p>
                        <ul class="mt-1.5 flex list-disc flex-col gap-1.5 pl-4 text-xs leading-6 text-soft marker:text-accent sm:mt-2 sm:gap-2 sm:text-sm sm:leading-7">
                            @foreach ($experience['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                </li>
            @empty
                <li class="text-sm text-soft">{{ __('portfolio.experience.empty') }}</li>
            @endforelse
        </ol>
    </div>
</section>
