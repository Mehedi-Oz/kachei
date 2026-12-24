@props([
    'active' => 'overview',
    'queueCount' => null,
    'disputesCount' => 3,
])

@php
    use App\Support\AdminVerificationDemo;

    $queueCount ??= class_exists(AdminVerificationDemo::class) ? count(AdminVerificationDemo::vendors()) : 12;

    /* Every item is a real link so it works without JavaScript. The dashboard
       intercepts clicks marked data-nav-link to switch panels in place. */
    $items = [
        ['key' => 'overview', 'label' => 'Overview', 'icon' => 'home', 'href' => route('admin.dashboard'), 'badge' => null],
        ['key' => 'verifications', 'label' => 'Verifications', 'icon' => 'shield-check', 'href' => route('admin.verifications.index'), 'badge' => $queueCount],
        ['key' => 'disputes', 'label' => 'Disputes', 'icon' => 'alert-circle', 'href' => route('admin.dashboard').'#disputes', 'badge' => $disputesCount],
        ['key' => 'users', 'label' => 'Users', 'icon' => 'users', 'href' => route('admin.dashboard').'#users', 'badge' => null],
        ['key' => 'audit', 'label' => 'Audit log', 'icon' => 'file-text', 'href' => route('admin.dashboard').'#audit', 'badge' => null],
        ['key' => 'account', 'label' => 'Account', 'icon' => 'settings', 'href' => route('admin.dashboard').'#account', 'badge' => null],
    ];
@endphp

<aside {{ $attributes->merge(['class' => 'hidden lg:sticky lg:top-[92px] lg:flex lg:w-[248px] lg:shrink-0 lg:flex-col lg:gap-4']) }} aria-label="Admin navigation">
    <nav class="flex flex-col gap-1 rounded-panel-sm border border-border bg-surface p-3 shadow-sm">
        <p class="px-3 pb-2 pt-1 font-label text-label-sm font-semibold text-muted">Menu</p>
        @foreach ($items as $item)
            <a
                href="{{ $item['href'] }}"
                data-nav-link="{{ $item['key'] }}"
                @if ($item['key'] === $active) aria-current="page" @endif
                class="dashboard-nav-item"
            >
                <span class="dashboard-nav-icon"><x-icon :name="$item['icon']" class="h-[18px] w-[18px]" /></span>
                <span>{{ $item['label'] }}</span>
                @if ($item['badge'] !== null)
                    <span class="dashboard-nav-badge">{{ $item['badge'] }}</span>
                @endif
            </a>
        @endforeach
    </nav>
</aside>
