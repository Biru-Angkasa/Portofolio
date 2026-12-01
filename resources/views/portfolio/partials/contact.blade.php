@php
    $channelMeta = static function (array $social): string {
        $platform = $social['platform'] ?? 'website';
        $url = (string) ($social['url'] ?? '');

        if ($platform === 'whatsapp') {
            return __('portfolio.contact.whatsapp_meta');
        }

        $host = preg_replace('/^www\./i', '', (string) parse_url($url, PHP_URL_HOST));
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        if ($host !== '' && $path !== '') {
            return $host.'/'.$path;
        }

        return $host !== '' ? $host : $url;
    };
@endphp
<section id="kontak" class="interactive-section border-t border-line" data-network-background="ripple">
    <div class="mx-auto w-full max-w-7xl px-5 py-16 md:px-8 md:py-24">
        <div class="overflow-hidden rounded-[2rem] border border-line bg-paper shadow-[0_24px_60px_-34px_rgba(16,39,67,0.16)]">
            <div class="grid lg:grid-cols-[minmax(0,1.12fr)_minmax(0,0.88fr)]">
                <div class="flex flex-col justify-between gap-8 p-7 sm:p-10 lg:p-12">
                    <div class="flex flex-col items-start gap-5">
                        <div class="inline-flex flex-wrap items-center gap-2.5 rounded-full border border-line bg-wash px-3.5 py-1.5 text-xs font-medium text-ink">
                            <span class="size-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                            <span>{{ __('portfolio.contact.availability') }}</span>
                        </div>

                        <div class="flex flex-col gap-3">
                            <p class="section-label">{{ __('portfolio.contact.label') }}</p>
                            <h2 class="text-3xl leading-[1.12] font-semibold tracking-[-0.04em] text-ink sm:text-4xl lg:text-[3rem]">{{ $portfolio['contact_title'] }}</h2>
                            <p class="max-w-lg text-base leading-8 text-soft">{{ $portfolio['contact_intro'] }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-4 rounded-2xl border border-line bg-wash/80 p-4 sm:p-5">
                            <div class="flex items-start gap-3.5">
                                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-paper text-accent shadow-xs ring-1 ring-line" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4.5">
                                        <rect width="20" height="16" x="2" y="4" rx="2" />
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-semibold tracking-[0.14em] text-soft uppercase">{{ __('portfolio.contact.direct_email') }}</p>
                                    <a href="mailto:{{ $portfolio['email'] }}" class="mt-0.5 block text-base font-semibold break-all text-ink transition-colors hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:text-lg">{{ $portfolio['email'] }}</a>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <a href="mailto:{{ $portfolio['email'] }}" class="portfolio-button px-5 py-2.5 text-sm" data-magnet>
                                    <span>{{ __('portfolio.contact.send_email') }}</span>
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4"><path d="M7 17 17 7M7 7h10v10" /></svg>
                                </a>
                                <button
                                    type="button"
                                    data-copy-email="{{ $portfolio['email'] }}"
                                    data-copy-email-copied="{{ __('portfolio.contact.email_copied') }}"
                                    data-copy-email-status-text="{{ __('portfolio.contact.email_copied_status', ['email' => $portfolio['email']]) }}"
                                    data-copy-email-fallback-text="{{ __('portfolio.contact.email_copy_fallback', ['email' => $portfolio['email']]) }}"
                                    class="inline-flex items-center justify-center rounded-full border border-line bg-paper px-5 py-2.5 text-sm font-semibold text-accent transition-colors hover:border-accent hover:bg-paper focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent"
                                >{{ __('portfolio.contact.copy_email') }}</button>
                            </div>
                            <span class="sr-only" aria-live="polite" data-copy-email-status></span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 pt-1 text-sm text-soft">
                            <span class="inline-flex items-center gap-2">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4 text-accent">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <span>{{ $portfolio['location'] }}</span>
                            </span>
                            <a href="{{ $cvRoute }}" download class="inline-flex items-center gap-2 font-semibold text-accent transition-colors hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                                <span>{{ __('portfolio.contact.download_cv_pdf') }}</span>
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4"><path d="M12 3v12m-5-5 5 5 5-5M5 17v4h14v-4" /></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="relative flex flex-col justify-between gap-7 bg-[#102743] p-7 text-white sm:p-10 lg:p-12">
                    <div class="pointer-events-none absolute inset-0 opacity-25" style="background-image: radial-gradient(circle at 100% 0%, rgba(125, 179, 255, 0.35), transparent 52%), radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px); background-size: 100% 100%, 22px 22px;" aria-hidden="true"></div>

                    <div class="relative flex flex-col gap-2">
                        <p class="text-xs font-semibold tracking-[0.16em] text-slate-300 uppercase">{{ __('portfolio.contact.direct_channels') }}</p>
                        <p class="text-lg font-semibold tracking-tight text-white">{{ __('portfolio.contact.channels_subtitle') }}</p>
                    </div>

                    <div class="relative flex flex-col gap-3">
                        @foreach ($portfolio['socials'] as $social)
                            @continue(blank($social['url'] ?? null))
                            <a
                                href="{{ $social['url'] }}"
                                aria-label="{{ $social['label'] }}"
                                title="{{ $social['label'] }}"
                                data-social-link="{{ $social['platform'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex items-center justify-between gap-4 rounded-2xl border border-white/12 bg-white/[0.05] px-4 py-3.5 transition-colors hover:border-white/30 hover:bg-white/[0.1] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                            >
                                <span class="flex min-w-0 items-center gap-3.5">
                                    <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white transition-colors group-hover:bg-white group-hover:text-ink">
                                        @include('portfolio.partials.social-icon', ['platform' => $social['platform']])
                                    </span>
                                    <span class="flex min-w-0 flex-col">
                                        <span class="truncate text-sm font-semibold text-white">{{ $social['label'] }}</span>
                                        <span class="truncate text-xs text-slate-300">{{ $channelMeta($social) }}</span>
                                    </span>
                                </span>
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0 text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white"><path d="M7 17 17 7M7 7h10v10" /></svg>
                            </a>
                        @endforeach
                    </div>

                    <div class="relative flex flex-wrap items-center justify-between gap-2 border-t border-white/12 pt-5 text-xs text-slate-300">
                        <span>{{ $portfolio['role'] }}</span>
                        <span class="text-slate-400">{{ __('portfolio.contact.support_mode') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
