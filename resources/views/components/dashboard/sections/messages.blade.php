@props([
    'mode' => 'customer',
    'threads' => [],
    'active' => [],
])

<section data-dashboard-panel="messages" data-subtitle="{{ __('Conversations tied to your bookings.') }}" hidden class="flex flex-col gap-5 lg:gap-6">
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(320px,1fr)] xl:gap-6">
        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-title text-title-lg text-ink">{{ __('Messages') }}</h2>
                    <p class="mt-1 font-body text-body-sm text-muted">{{ __('Keep every booking conversation in one place.') }}</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]">{{ __('3 new') }}</span>
            </div>

            <ul class="mt-4 flex flex-col gap-2">
                @foreach ($threads as $thread)
                    <li>
                        <button type="button" class="flex w-full items-start gap-3 rounded-2xl border p-3.5 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus {{ $thread['active'] ? 'border-primary/25 bg-mint-50' : 'border-border bg-surface hover:bg-soft' }}">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-sm font-bold text-primary-dark" aria-hidden="true">{{ $thread['initials'] }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center justify-between gap-2">
                                    <span class="truncate font-label text-label-md font-semibold text-ink">{{ $thread['name'] }}</span>
                                    <span class="shrink-0 font-body text-[12px] leading-4 text-muted">{{ $thread['time'] }}</span>
                                </span>
                                <span class="mt-0.5 block truncate font-body text-[13px] leading-5 text-muted">{{ $thread['service'] }}</span>
                                <span class="mt-1 block line-clamp-1 font-body text-[13px] leading-5 {{ $thread['unread'] > 0 ? 'font-medium text-ink' : 'text-body' }}">{{ $thread['snippet'] }}</span>
                            </span>
                            @if ($thread['unread'] > 0)
                                <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-saffron px-1.5 font-label text-[11px] font-bold text-on-saffron" aria-label="{{ __(':count unread messages', ['count' => $thread['unread']]) }}">{{ $thread['unread'] }}</span>
                            @endif
                        </button>
                    </li>
                @endforeach
            </ul>
        </article>

        <article class="flex flex-col rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-3 border-b border-border pb-4">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-md font-bold text-primary-dark" aria-hidden="true">{{ $active['initials'] ?? '' }}</span>
                <div class="min-w-0">
                    <h3 class="truncate font-label text-label-md font-semibold text-ink">{{ $active['name'] ?? '' }}</h3>
                    <p class="mt-0.5 truncate font-body text-[13px] leading-5 text-muted">{{ $active['subtitle'] ?? '' }}</p>
                </div>
                <span class="ml-auto inline-flex shrink-0 items-center gap-1 rounded-full bg-mint-50 px-2.5 py-1 font-label text-label-sm font-semibold text-primary">
                    <x-icon :name="$active['badgeIcon'] ?? 'shield-check'" class="h-3.5 w-3.5" />
                    <span>{{ __($active['badgeLabel'] ?? 'Verified pro') }}</span>
                </span>
            </div>

            <div class="flex flex-1 flex-col gap-3 py-5">
                @foreach ($active['messages'] ?? [] as $message)
                    <div class="max-w-[85%] {{ $message['align'] === 'end' ? 'self-end rounded-br-md bg-primary text-white' : 'self-start rounded-bl-md bg-soft text-ink' }} rounded-2xl px-4 py-2.5 font-body text-body-sm">
                        {{ $message['text'] }}
                    </div>
                @endforeach
            </div>

            <div class="border-t border-border pt-4">
                <div class="flex items-center gap-2 rounded-full border border-border bg-canvas p-1.5 pl-4">
                    <input type="text" disabled aria-label="{{ __('Reply unavailable until live chat is enabled') }}" placeholder="{{ __('Live chat opens with real bookings') }}" class="min-w-0 flex-1 border-0 bg-transparent font-body text-body-sm text-ink placeholder:text-muted focus:outline-none focus:ring-0 disabled:cursor-not-allowed">
                    <button type="button" disabled class="inline-flex h-10 w-10 shrink-0 cursor-not-allowed items-center justify-center rounded-full bg-primary text-white opacity-60" aria-label="{{ __('Send reply') }}">
                        <x-icon name="send" class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </article>
    </div>
</section>
