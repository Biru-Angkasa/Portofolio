<section id="tentang" class="interactive-section border-y border-line bg-wash" data-network-background="grid">
    <div class="mx-auto grid w-full max-w-7xl items-start gap-8 px-5 py-10 sm:gap-10 md:px-8 md:py-20 lg:grid-cols-2 lg:gap-20">
        <div class="flex flex-col gap-3.5 sm:gap-5 lg:sticky lg:top-28 lg:self-start">
            <p class="section-label">{{ __('portfolio.about.label') }}</p>
            <h2 class="section-title">{{ $portfolio['about_title'] }}</h2>
            <p class="text-sm leading-7 whitespace-pre-line text-soft sm:text-base sm:leading-8">{{ $portfolio['about'] }}</p>
        </div>
        @include('portfolio.partials.skills')
    </div>
</section>
