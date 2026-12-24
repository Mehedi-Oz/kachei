@props([
    'active' => 'overview',
])

@php
    $items = [
        ['key' => 'overview', 'label' => 'Overview', 'icon' => 'home', 'href' => route('admin.dashboard')],
        ['key' => 'verifications', 'label' => 'Verify', 'icon' => 'shield-check', 'href' => route('admin.verifications.index')],
        ['key' => 'disputes', 'label' => 'Disputes', 'icon' => 'alert-circle', 'href' => route('admin.dashboard').'#disputes'],
        ['key' => 'users', 'label' => 'Users', 'icon' => 'users', 'href' => route('admin.dashboard').'#users'],
        ['key' => 'audit', 'label' => 'Audit', 'icon' => 'file-text', 'href' => route('admin.dashboard').'#audit'],
        ['key' => 'account', 'label' => 'Account', 'icon' => 'settings', 'href' => route('admin.dashboard').'#account'],
    ];
@endphp

<nav {{ $attributes->merge(['class' => 'fixed inset-x-0 bottom-0 z-40 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] lg:hidden']) }} aria-label="Mobile admin navigation">
    <div class="mx-auto flex max-w-md items-center justify-between gap-0.5 rounded-full border border-border bg-surface p-1.5 shadow-[0_18px_44px_-16px_rgba(0,0,0,0.7)]">
        @foreach ($items as $item)
            <a
                href="{{ $item['href'] }}"
                data-nav-link="{{ $item['key'] }}"
                @if ($item['key'] === $active) aria-current="page" @endif
                class="dashboard-tab"
            >
                <span class="dashboard-tab-icon"><x-icon :name="$item['icon']" class="h-[18px] w-[18px]" /></span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
