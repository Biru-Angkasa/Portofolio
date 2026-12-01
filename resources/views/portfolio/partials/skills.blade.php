<div id="keahlian" class="flex min-w-0 flex-col gap-4 sm:gap-6">
    <h3 class="text-lg font-semibold tracking-tight sm:text-xl">{{ $portfolio['skills_title'] }}</h3>
    <dl class="flex flex-col gap-4 sm:gap-5">
        @foreach ($portfolio['skills'] as $skill)
            <div class="flex flex-col gap-2.5 border-b border-line pb-4 last:border-0 last:pb-0 sm:gap-3 sm:pb-5">
                <dt class="text-xs font-semibold text-accent sm:text-sm">{{ $skill['name'] }}</dt>
                <dd class="flex flex-wrap gap-1.5 sm:gap-2">
                    @foreach ($skill['items'] as $item)
                        <span class="rounded-lg border border-line bg-paper px-2.5 py-1 text-[11px] text-soft sm:px-3 sm:py-1.5 sm:text-xs">{{ $item }}</span>
                    @endforeach
                </dd>
            </div>
        @endforeach
    </dl>
</div>
