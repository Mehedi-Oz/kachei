@extends('layouts.admin', [
    'title' => 'Admin console',
    'body' => 'bg-canvas text-ink font-body min-h-screen antialiased selection:bg-primary/15 selection:text-primary',
    'page' => 'admin',
])

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Reddit+Sans:wght@400..700&family=JetBrains+Mono:wght@400..500&display=swap">
@endpush

@section('content')
@php
    $currentUser = auth()->user();
    $adminName = $currentUser?->name ?? 'Tahmid Islam';
    $nameParts = collect(preg_split('/\s+/', trim($adminName)) ?: [])->filter()->take(2);
    $initials = $nameParts->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'A';
    $adminEmail = $currentUser?->email ?? 'admin@kachei.app';

    /* Dummy data for now — replace with real queries once wired. */
    $stats = [
        ['icon' => 'users', 'iconClass' => 'bg-lime-50 text-primary', 'value' => '1,284', 'label' => 'Total users', 'note' => '+38 new this week'],
        ['icon' => 'shield-check', 'iconClass' => 'bg-accent-tint text-on-accent-tint', 'value' => '12', 'label' => 'Pending verifications', 'note' => '5 NID · 4 trade licences'],
        ['icon' => 'alert-circle', 'iconClass' => 'bg-warning-tint text-on-warning-tint', 'value' => '3', 'label' => 'Open disputes', 'note' => '1 breaches SLA today'],
        ['icon' => 'bar-chart-3', 'iconClass' => 'bg-lime-50 text-primary', 'value' => '৳4.2L', 'label' => 'Monthly volume', 'note' => '+18% vs last month'],
    ];

    $reviewQueue = [
        ['initials' => 'FR', 'name' => 'Farhana Rahman', 'type' => 'National ID', 'time' => '2h ago'],
        ['initials' => 'ME', 'name' => 'Mehedi Electric', 'type' => 'Trade licence', 'time' => '4h ago'],
        ['initials' => 'SC', 'name' => 'Sharmin Cleaning', 'type' => 'Certification', 'time' => 'Yesterday'],
    ];

    /* Sourced from the demo queue so every row links to its review page. */
    $verifications = collect(\App\Support\AdminVerificationDemo::vendors())
        ->sortBy('submitted')
        ->values()
        ->map(fn (array $submission): array => [
            'id' => $submission['id'],
            'initials' => $submission['initials'],
            'name' => $submission['name'],
            'type' => $submission['document_labels'],
            'meta' => $submission['role'].' · '.$submission['area'],
            'submitted' => $submission['submitted_label'],
            'age' => $submission['age_label'],
            'documents' => $submission['document_count'],
            'chip' => $submission['overdue']
                ? 'border-warning/30 bg-warning-tint text-on-warning-tint'
                : 'border-lime-200 bg-lime-50 text-primary',
        ])
        ->all();

    $disputes = [
        ['id' => '#DSP-1042', 'initials' => 'NJ', 'customer' => 'Nusrat Jahan', 'vendor' => 'Rafiqul Islam', 'service' => 'AC servicing & gas refill', 'amount' => '৳1,850', 'opened' => 'Opened today', 'status' => 'SLA breach', 'chip' => 'border-danger/25 bg-danger-tint text-danger'],
        ['id' => '#DSP-1039', 'initials' => 'TA', 'customer' => 'Tanvir Ahmed', 'vendor' => 'Mehedi Electric', 'service' => 'Fan & switch repair', 'amount' => '৳1,100', 'opened' => 'Opened yesterday', 'status' => 'Escalated', 'chip' => 'border-warning/30 bg-warning-tint text-on-warning-tint'],
        ['id' => '#DSP-1036', 'initials' => 'SI', 'customer' => 'Sadia Islam', 'vendor' => 'Sharmin Cleaning', 'service' => 'Deep home cleaning', 'amount' => '৳2,400', 'opened' => 'Opened 2 days ago', 'status' => 'Under review', 'chip' => 'border-border bg-soft text-body'],
    ];

    $users = [
        ['initials' => 'NJ', 'name' => 'Nusrat Jahan', 'email' => 'nusrat@example.com', 'role' => 'Customer', 'roleChip' => 'border-lime-200 bg-lime-50 text-primary', 'status' => 'Active', 'statusChip' => 'border-success-tint bg-success-tint text-on-success-tint', 'joined' => 'Joined 12 Nov 2026'],
        ['initials' => 'RI', 'name' => 'Rafiqul Islam', 'email' => 'rafiqul@example.com', 'role' => 'Vendor', 'roleChip' => 'border-accent-tint bg-accent-tint text-on-accent-tint', 'status' => 'Verified', 'statusChip' => 'border-success-tint bg-success-tint text-on-success-tint', 'joined' => 'Joined 3 Oct 2026'],
        ['initials' => 'TA', 'name' => 'Tanvir Ahmed', 'email' => 'tanvir@example.com', 'role' => 'Customer', 'roleChip' => 'border-lime-200 bg-lime-50 text-primary', 'status' => 'Active', 'statusChip' => 'border-success-tint bg-success-tint text-on-success-tint', 'joined' => 'Joined 28 Sep 2026'],
        ['initials' => 'ME', 'name' => 'Mehedi Electric', 'email' => 'mehedi@example.com', 'role' => 'Vendor', 'roleChip' => 'border-accent-tint bg-accent-tint text-on-accent-tint', 'status' => 'Pending review', 'statusChip' => 'border-warning/30 bg-warning-tint text-on-warning-tint', 'joined' => 'Joined 20 Dec 2026'],
        ['initials' => 'RK', 'name' => 'Rumana Karim', 'email' => 'rumana@kachei.app', 'role' => 'Support', 'roleChip' => 'border-border bg-soft text-body', 'status' => 'Active', 'statusChip' => 'border-success-tint bg-success-tint text-on-success-tint', 'joined' => 'Joined 1 Aug 2026'],
    ];

    $auditLog = [
        ['time' => '10:42 AM', 'actor' => 'Tahmid Islam', 'action' => 'Approved trade licence', 'target' => 'Mehedi Electric', 'ip' => '103.21.44.18'],
        ['time' => '10:15 AM', 'actor' => 'Rumana Karim', 'action' => 'Opened dispute', 'target' => '#DSP-1042', 'ip' => '103.21.44.27'],
        ['time' => '09:58 AM', 'actor' => 'Tahmid Islam', 'action' => 'Rejected NID submission', 'target' => 'Jahid Hasan', 'ip' => '103.21.44.18'],
        ['time' => '09:30 AM', 'actor' => 'System', 'action' => 'Flagged SLA breach', 'target' => '#DSP-1042', 'ip' => '—'],
        ['time' => '09:04 AM', 'actor' => 'Rumana Karim', 'action' => 'Signed in', 'target' => 'Support console', 'ip' => '103.21.44.27'],
    ];
@endphp

    <header class="sticky top-0 z-50 px-3 pt-3 md:px-5 md:pt-4">
        <div class="mx-auto w-full max-w-[1360px]">
            <div class="dashboard-navbar flex min-h-[60px] items-center justify-between gap-2 rounded-[20px] px-3 lg:min-h-[68px] lg:gap-4 lg:rounded-full lg:pl-4 lg:pr-3">
                <div class="flex min-w-0 items-center gap-2 lg:gap-4">
                    <a href="{{ url('/') }}" class="inline-flex min-h-[44px] shrink-0 items-center rounded-full pr-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-highlight" aria-label="Kachei home">
                        <x-brand-logo tone="light" class="h-5 w-auto lg:h-[22px]" sizes="(min-width: 1024px) 6.5rem, 5rem" />
                    </a>
                    <span class="hidden h-6 w-px bg-white/15 xl:block" aria-hidden="true"></span>
                    <span class="hidden items-center gap-1.5 font-label text-label-sm font-semibold text-white/60 xl:inline-flex">
                        <x-icon name="shield-check" class="h-3.5 w-3.5" />
                        <span>Admin console</span>
                    </span>
                </div>

                <form role="search" action="{{ url('/admin') }}" method="GET" class="relative hidden min-w-0 flex-1 md:block md:max-w-[400px]">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/55">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input type="search" name="q" aria-label="Search users, verifications or disputes" placeholder="Search users, verifications or disputes..." class="h-10 w-full rounded-full border border-white/15 bg-white/10 pl-10 pr-4 font-body text-body-sm text-white placeholder:text-white/50 transition focus:border-highlight/70 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-highlight/40">
                </form>

                <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                    <button type="button" aria-label="Notifications" class="relative hidden h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/[0.06] text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-highlight sm:inline-flex">
                        <x-icon name="bell" class="h-[18px] w-[18px]" />
                        <span class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-highlight ring-2 ring-[#141414]" aria-hidden="true"></span>
                    </button>

                    <div class="relative">
                        <button type="button" id="account-menu-btn" aria-expanded="false" aria-haspopup="true" class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] p-1 pr-1.5 text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-highlight lg:pr-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-highlight font-label text-label-sm font-bold text-on-highlight" aria-hidden="true">{{ $initials }}</span>
                            <x-icon name="chevron-down" class="dashboard-chevron hidden h-4 w-4 text-white/70 sm:block" />
                            <span class="sr-only">Account menu</span>
                        </button>

                        <div id="account-menu-dropdown" hidden role="menu" class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-border bg-surface p-1.5 text-ink shadow-[0_18px_44px_-18px_rgba(0,0,0,0.7)]">
                            <button type="button" data-nav-target="account" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="user" class="h-4 w-4" />
                                </span>
                                <span>Account &amp; MFA</span>
                            </button>
                            <button type="button" data-nav-target="audit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="file-text" class="h-4 w-4" />
                                </span>
                                <span>Audit log</span>
                            </button>
                            <div class="my-1 border-t border-border"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-error transition hover:bg-danger-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-danger-tint text-error">
                                        <x-icon name="log-out" class="h-4 w-4" />
                                    </span>
                                    <span>Sign out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-5 px-4 pb-28 pt-5 md:px-6 lg:flex-row lg:items-start lg:gap-6 lg:pb-10 lg:pt-7">
        <x-admin.sidebar active="overview" />

        <main class="flex min-w-0 flex-1 flex-col gap-5 lg:gap-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <p class="inline-flex items-center gap-2 font-label text-label-sm font-semibold text-primary">
                        <span class="inline-flex h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                        <span>Operations control</span>
                    </p>
                    <h1 id="section-title" class="mt-2 font-display text-[30px] font-medium leading-[1.1] tracking-[-0.03em] text-ink sm:text-[36px]">Overview</h1>
                    <p class="mt-2 max-w-2xl font-body text-[15px] leading-6 text-body">Verifications, disputes and platform health at a glance.</p>
                </div>
                <button type="button" data-nav-target="verifications" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 self-start rounded-full bg-accent px-5 py-2.5 font-label text-label-md font-semibold text-on-accent transition hover:bg-accent-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas sm:self-auto">
                    <x-icon name="shield-check" class="h-4 w-4" />
                    <span>Review queue</span>
                </button>
            </div>

            {{-- Overview --}}
            <section data-dashboard-panel="overview" data-title="Overview" class="flex flex-col gap-5 lg:gap-6">
                <article class="hero-gradient relative overflow-hidden rounded-panel-sm p-5 text-white sm:p-7 lg:rounded-panel lg:p-8">
                    <div class="relative grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(300px,1fr)] lg:items-end">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 font-label text-label-sm font-semibold text-white/90">
                                    <x-icon name="shield-check" class="h-3.5 w-3.5 text-highlight" />
                                    <span>Platform health</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-highlight px-3 py-1 font-label text-label-sm font-semibold text-on-highlight">
                                    <span class="h-1.5 w-1.5 rounded-full bg-on-highlight" aria-hidden="true"></span>
                                    <span>5 reviews due today</span>
                                </span>
                            </div>

                            <h2 class="mt-5 max-w-lg text-balance font-display text-[28px] font-medium leading-[1.15] tracking-[-0.03em] sm:text-[34px]">12 verifications and 3 disputes need your review</h2>
                            <p class="mt-3 max-w-lg font-body text-[15px] leading-6 text-white/75">
                                <span class="font-semibold text-highlight">Next up</span>:
                                trade licence review for Mehedi Electric, submitted 4 hours ago.
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-2.5">
                                <button type="button" data-nav-target="verifications" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-accent px-5 py-2.5 font-label text-label-md font-semibold text-on-accent transition hover:bg-accent-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-highlight focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                    <span>Open verification queue</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </button>
                                <button type="button" data-nav-target="disputes" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-white/20 bg-white/[0.07] px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-highlight">
                                    <x-icon name="alert-circle" class="h-4 w-4" />
                                    <span>Review disputes</span>
                                </button>
                            </div>
                        </div>

                        <div class="rounded-[20px] border border-white/12 bg-white/[0.08] p-4 backdrop-blur-sm lg:p-5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-label text-label-sm font-semibold text-white/65">Review queue</p>
                                <span class="font-label text-label-sm font-semibold text-white/50">24 Dec</span>
                            </div>
                            <ul class="mt-3 flex flex-col divide-y divide-white/10">
                                @foreach ($reviewQueue as $item)
                                    <li class="flex items-center gap-3 py-3 first:pt-1 last:pb-1">
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/12 font-label text-label-sm font-bold text-highlight" aria-hidden="true">{{ $item['initials'] }}</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate font-label text-label-md font-semibold text-white">{{ $item['name'] }}</p>
                                            <p class="mt-0.5 truncate font-body text-[13px] leading-5 text-white/65">{{ $item['type'] }}</p>
                                        </div>
                                        <span class="shrink-0 font-label text-label-sm font-semibold text-white/60">{{ $item['time'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </article>

                <div class="grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-4">
                    @foreach ($stats as $stat)
                        <article class="flex flex-col gap-4 rounded-panel-sm border border-border bg-surface p-4 shadow-sm sm:p-5">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['iconClass'] }}" aria-hidden="true">
                                <x-icon :name="$stat['icon']" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <p class="font-mono text-[26px] font-medium leading-none tracking-[-0.02em] text-ink">{{ $stat['value'] }}</p>
                                <p class="mt-2 font-label text-label-md font-semibold text-ink">{{ $stat['label'] }}</p>
                                <p class="mt-0.5 font-body text-[13px] leading-5 text-muted">{{ $stat['note'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.35fr)_minmax(300px,1fr)] xl:items-start xl:gap-6">
                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="font-title text-title-lg text-ink">Pending verifications</h3>
                                <p class="mt-1 font-body text-body-sm text-muted">Oldest submissions still waiting on a decision</p>
                            </div>
                            <a href="{{ route('admin.verifications.index') }}" class="inline-flex min-h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 font-label text-label-sm font-semibold text-primary transition hover:bg-lime-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span>See all</span>
                                <x-icon name="chevron-right" class="h-4 w-4" />
                            </a>
                        </div>

                        <ul class="mt-4 flex flex-col divide-y divide-border">
                            @foreach (array_slice($verifications, 0, 4) as $item)
                                <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-lime-100 font-label text-label-sm font-bold text-primary" aria-hidden="true">{{ $item['initials'] }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-label text-label-md font-semibold text-ink">{{ $item['name'] }}</p>
                                        <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $item['meta'] }}</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                        <span class="shrink-0 font-body text-[12px] leading-4 text-muted">{{ $item['age'] }}</span>
                                        <a href="{{ route('admin.verifications.show', $item['id']) }}" class="inline-flex min-h-9 items-center gap-1 rounded-full border border-border-warm bg-soft px-3 py-1.5 font-label text-label-sm font-semibold text-ink transition hover:border-primary/60 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                            <span>Review</span>
                                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </article>

                    <div class="flex flex-col gap-5 xl:gap-6">
                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-title text-title-lg text-ink">Open disputes</h3>
                                    <p class="mt-1 font-body text-body-sm text-muted">Needs mediation today</p>
                                </div>
                                <span class="inline-flex shrink-0 items-center rounded-full bg-danger-tint px-2.5 py-1 font-label text-label-sm font-semibold text-danger">1 SLA breach</span>
                            </div>

                            <ul class="mt-4 flex flex-col gap-2.5">
                                @foreach (array_slice($disputes, 0, 2) as $dispute)
                                    <li class="rounded-2xl border border-border bg-canvas/70 p-3.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-label text-label-md font-semibold text-ink">{{ $dispute['id'] }} · {{ $dispute['amount'] }}</p>
                                            <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-1 font-label text-[11px] font-semibold {{ $dispute['chip'] }}">{{ $dispute['status'] }}</span>
                                        </div>
                                        <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $dispute['customer'] }} vs {{ $dispute['vendor'] }}</p>
                                        <p class="mt-0.5 font-body text-[12px] leading-5 text-muted">{{ $dispute['service'] }} · {{ $dispute['opened'] }}</p>
                                    </li>
                                @endforeach
                            </ul>

                            <button type="button" data-nav-target="disputes" class="mt-4 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full border border-border bg-surface px-4 py-2 font-label text-label-md font-semibold text-primary transition hover:border-primary/30 hover:bg-lime-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span>Open dispute desk</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </article>

                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-title text-title-lg text-ink">Audit stream</h3>
                                    <p class="mt-1 font-body text-body-sm text-muted">Latest privileged actions</p>
                                </div>
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent-tint text-on-accent-tint" aria-hidden="true">
                                    <x-icon name="file-text" class="h-[18px] w-[18px]" />
                                </span>
                            </div>

                            <ul class="mt-4 flex flex-col divide-y divide-border">
                                @foreach (array_slice($auditLog, 0, 3) as $entry)
                                    <li class="flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                                        <div class="min-w-0 flex-1">
                                            <p class="font-label text-label-md font-semibold text-ink">{{ $entry['action'] }}</p>
                                            <p class="mt-0.5 font-body text-[13px] leading-5 text-body">{{ $entry['actor'] }} · {{ $entry['target'] }}</p>
                                        </div>
                                        <span class="shrink-0 font-body text-[12px] leading-4 text-muted">{{ $entry['time'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    </div>
                </div>
            </section>

            {{-- Verifications --}}
            <section data-dashboard-panel="verifications" data-title="Verifications" hidden class="flex flex-col gap-5 lg:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-title text-title-lg text-ink">Verification queue</h2>
                            <p class="mt-1 font-body text-body-sm text-muted">The three oldest NID, trade-licence and certification submissions. Open one to read its documents.</p>
                        </div>
                        <a href="{{ route('admin.verifications.index') }}" class="inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 font-label text-label-md font-semibold text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                            <span>Open full queue</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    <ul class="mt-5 flex flex-col divide-y divide-border">
                        @foreach (array_slice($verifications, 0, 3) as $item)
                            <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-lime-100 font-label text-label-sm font-bold text-primary" aria-hidden="true">{{ $item['initials'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-label text-label-md font-semibold text-ink">{{ $item['name'] }}</p>
                                    <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $item['meta'] }}</p>
                                    <p class="mt-0.5 font-body text-[12px] leading-5 text-muted">
                                        Submitted {{ $item['submitted'] }} · {{ $item['age'] }} · {{ $item['documents'] }} {{ str('document')->plural($item['documents']) }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $item['chip'] }}">
                                        {{ $item['documents'] }} {{ str('file')->plural($item['documents']) }}
                                    </span>
                                    <a href="{{ route('admin.verifications.show', $item['id']) }}" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-full border border-border-warm bg-soft px-3.5 py-1.5 font-label text-label-sm font-semibold text-ink transition hover:border-primary/60 hover:bg-lime-50 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                        <span>Review</span>
                                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section>

            {{-- Disputes --}}
            <section data-dashboard-panel="disputes" data-title="Disputes" hidden class="flex flex-col gap-5 lg:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-title text-title-lg text-ink">Dispute desk</h2>
                            <p class="mt-1 font-body text-body-sm text-muted">Open booking disputes and SLA breaches.</p>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-full bg-warning-tint px-2.5 py-1 font-label text-label-sm font-semibold text-on-warning-tint">3 open</span>
                    </div>

                    <ul class="mt-5 flex flex-col gap-3">
                        @foreach ($disputes as $dispute)
                            <li class="rounded-2xl border border-border bg-canvas/70 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                    <p class="font-label text-label-md font-semibold text-ink">{{ $dispute['id'] }} · {{ $dispute['service'] }}</p>
                                    <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $dispute['chip'] }}">{{ $dispute['status'] }}</span>
                                </div>
                                <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $dispute['customer'] }} vs {{ $dispute['vendor'] }} · {{ $dispute['amount'] }}</p>
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-border pt-3">
                                    <span class="inline-flex items-center gap-1.5 font-label text-label-sm font-semibold text-muted">
                                        <x-icon name="clock" class="h-3.5 w-3.5" />
                                        {{ $dispute['opened'] }}
                                    </span>
                                    <button type="button" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-full bg-primary px-3.5 py-1.5 font-label text-label-sm font-semibold text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                                        <span>Mediate</span>
                                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section>

            {{-- Users --}}
            <section data-dashboard-panel="users" data-title="Users" hidden class="flex flex-col gap-5 lg:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-title text-title-lg text-ink">User directory</h2>
                            <p class="mt-1 font-body text-body-sm text-muted">Search and manage customer, vendor and staff accounts.</p>
                        </div>
                        <div class="inline-flex w-fit flex-wrap items-center rounded-full border border-border bg-soft p-1" role="group" aria-label="User role filters">
                            <button type="button" aria-pressed="true" class="min-h-9 rounded-full bg-surface px-4 py-1.5 font-label text-label-sm font-semibold text-ink shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">All</button>
                            <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">Customers</button>
                            <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">Vendors</button>
                            <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">Staff</button>
                        </div>
                    </div>

                    <ul class="mt-5 flex flex-col divide-y divide-border">
                        @foreach ($users as $user)
                            <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-lime-100 font-label text-label-sm font-bold text-primary" aria-hidden="true">{{ $user['initials'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-label text-label-md font-semibold text-ink">{{ $user['name'] }}</p>
                                    <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $user['email'] }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $user['roleChip'] }}">{{ $user['role'] }}</span>
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $user['statusChip'] }}">{{ $user['status'] }}</span>
                                    <span class="shrink-0 font-body text-[12px] leading-4 text-muted">{{ $user['joined'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section>

            {{-- Audit log --}}
            <section data-dashboard-panel="audit" data-title="Audit log" hidden class="flex flex-col gap-5 lg:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-title text-title-lg text-ink">Audit log</h2>
                            <p class="mt-1 font-body text-body-sm text-muted">Privileged actions and sign-in attempts.</p>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-full bg-soft px-2.5 py-1 font-label text-label-sm font-semibold text-body">Today</span>
                    </div>

                    <ul class="mt-5 flex flex-col divide-y divide-border">
                        @foreach ($auditLog as $entry)
                            <li class="flex flex-col gap-2 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                <div class="min-w-0 flex-1">
                                    <p class="font-label text-label-md font-semibold text-ink">{{ $entry['action'] }}</p>
                                    <p class="mt-1 font-body text-[13px] leading-5 text-body">by {{ $entry['actor'] }} → {{ $entry['target'] }}</p>
                                </div>
                                <div class="flex items-center gap-3 sm:justify-end">
                                    <span class="font-body text-[12px] leading-4 text-muted tabular-nums">{{ $entry['ip'] }}</span>
                                    <span class="shrink-0 font-label text-label-sm font-semibold text-muted tabular-nums">{{ $entry['time'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section>

            {{-- Account --}}
            <section data-dashboard-panel="account" data-title="Account" hidden class="flex flex-col gap-5 lg:gap-6">
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(300px,1fr)] xl:gap-6">
                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary font-label text-label-lg font-medium text-on-primary" aria-hidden="true">{{ $initials }}</span>
                            <div class="min-w-0">
                                <h2 class="font-title text-title-lg text-ink">{{ $adminName }}</h2>
                                <p class="mt-0.5 font-body text-body-sm text-muted">Senior administrator</p>
                            </div>
                        </div>

                        <dl class="mt-5 flex flex-col divide-y divide-border border-t border-border pt-4">
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <dt class="font-body text-body-sm text-body">Email</dt>
                                <dd class="font-label text-label-md font-semibold text-ink">{{ $adminEmail }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <dt class="font-body text-body-sm text-body">Role</dt>
                                <dd class="font-label text-label-md font-semibold text-ink">Administrator</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <dt class="font-body text-body-sm text-body">Last sign in</dt>
                                <dd class="font-label text-label-md font-semibold text-ink">Today, 9:04 AM · Dhaka</dd>
                            </div>
                        </dl>
                    </article>

                    <div class="flex flex-col gap-5 xl:gap-6">
                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-title text-title-lg text-ink">Account &amp; MFA</h3>
                                    <p class="mt-1 font-body text-body-sm text-muted">Authenticator enrolment and recovery codes.</p>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full bg-success-tint px-2.5 py-1 font-label text-label-sm font-semibold text-on-success-tint">
                                    <x-icon name="shield-check" class="h-3.5 w-3.5" />
                                    MFA on
                                </span>
                            </div>

                            <dl class="mt-4 flex flex-col gap-2.5 border-t border-border pt-4">
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="font-body text-body-sm text-body">Authenticator app</dt>
                                    <dd class="font-label text-label-md font-semibold text-ink">Enrolled 4 Nov 2026</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="font-body text-body-sm text-body">Recovery codes left</dt>
                                    <dd class="font-label text-label-md font-semibold text-ink">8 of 10</dd>
                                </div>
                            </dl>

                            <form method="POST" action="{{ route('logout') }}" class="mt-4 border-t border-border pt-4">
                                @csrf
                                <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full border border-danger/25 bg-danger-tint px-4 py-2 font-label text-label-md font-semibold text-danger transition hover:bg-danger/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                    <x-icon name="log-out" class="h-4 w-4" />
                                    <span>Sign out</span>
                                </button>
                            </form>
                        </article>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <x-admin.mobile-nav active="overview" />
@endsection
