@extends('layouts.admin', [
    'title' => 'Verification queue',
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
    use App\Support\AdminVerificationDemo;
    use Illuminate\Support\Carbon;

    $all = AdminVerificationDemo::vendors();
    $stats = AdminVerificationDemo::stats();

    $filter = (string) request('filter', 'all');
    $query = trim((string) request('q', ''));

    $vendors = collect($all)->filter(function (array $vendor) use ($filter): bool {
        return match ($filter) {
            'overdue' => $vendor['overdue'],
            'urgent' => $vendor['priority'] === 'urgent',
            'flagged' => $vendor['flags'] !== [],
            'customer' => $vendor['role'] === 'Customer',
            default => true,
        };
    });

    if ($query !== '') {
        $needle = mb_strtolower($query);

        $vendors = $vendors->filter(fn (array $vendor): bool => str_contains(mb_strtolower(implode(' ', [
            $vendor['id'],
            $vendor['name'],
            $vendor['owner'],
            $vendor['category'],
            $vendor['area'],
        ])), $needle));
    }

    $vendors = $vendors->sortBy('submitted')->values();

    $filters = [
        ['key' => 'all', 'label' => 'All', 'count' => count($all)],
        ['key' => 'overdue', 'label' => 'Overdue', 'count' => $stats['overdue']],
        ['key' => 'urgent', 'label' => 'Urgent', 'count' => $stats['urgent']],
        ['key' => 'flagged', 'label' => 'Flagged', 'count' => count(array_filter($all, fn (array $vendor): bool => $vendor['flags'] !== []))],
        ['key' => 'customer', 'label' => 'Customers', 'count' => count(array_filter($all, fn (array $vendor): bool => $vendor['role'] === 'Customer'))],
    ];

    $priorityChip = [
        'urgent' => 'border-danger/30 bg-danger-tint text-danger',
        'high' => 'border-warning/30 bg-warning-tint text-on-warning-tint',
        'normal' => 'border-border bg-soft text-body',
        'low' => 'border-border bg-soft text-muted',
    ];
@endphp

    <x-admin.topbar />

    <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-5 px-4 pb-28 pt-5 md:px-6 lg:flex-row lg:items-start lg:gap-6 lg:pb-10 lg:pt-7">
        <x-admin.sidebar active="verifications" />

        <main class="flex min-w-0 flex-1 flex-col gap-5 lg:gap-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                    <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                    <span>Overview</span>
                </a>
                <h1 class="mt-2 font-display text-[30px] font-medium leading-[1.1] tracking-[-0.03em] text-ink sm:text-[36px]">Verification queue</h1>
                <p class="mt-2 max-w-2xl font-body text-[15px] leading-6 text-body">
                    Read-only list of every submission waiting on a decision. Open a submission to check the documents, then approve, reject or suspend from there.
                </p>
            </div>

            <div class="flex shrink-0 flex-col items-start gap-2 sm:items-end">
                <span class="inline-flex items-center gap-2 rounded-full border border-border bg-surface px-3 py-1.5 font-label text-label-sm font-semibold text-body">
                    <span class="inline-flex h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    {{ $stats['total'] }} awaiting review
                </span>
                <span class="font-body text-[13px] leading-5 text-muted">
                    {{ $stats['documents'] }} documents · {{ $stats['overdue'] }} overdue
                </span>
            </div>
        </div>

        {{-- Counters --}}
        <div class="grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-4">
            @foreach ([
                ['icon' => 'shield-check', 'iconClass' => 'bg-lime-50 text-primary', 'value' => $stats['total'], 'label' => 'In queue', 'note' => 'Newest first below'],
                ['icon' => 'clock', 'iconClass' => 'bg-warning-tint text-on-warning-tint', 'value' => $stats['overdue'], 'label' => 'Over 48 hours', 'note' => 'Past the one-day SLA'],
                ['icon' => 'file-text', 'iconClass' => 'bg-accent-tint text-on-accent-tint', 'value' => $stats['documents'], 'label' => 'Documents', 'note' => 'To check by hand'],
                ['icon' => 'flag', 'iconClass' => 'bg-danger-tint text-danger', 'value' => $stats['urgent'], 'label' => 'Urgent', 'note' => 'Disputes or chargebacks'],
            ] as $stat)
                <article class="flex flex-col gap-4 rounded-panel-sm border border-border bg-surface p-4 shadow-sm sm:p-5">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['iconClass'] }}" aria-hidden="true">
                        <x-icon :name="$stat['icon']" class="h-[18px] w-[18px]" />
                    </span>
                    <div>
                        <p class="font-display text-[28px] font-medium leading-none tracking-[-0.03em] text-ink tabular-nums">{{ $stat['value'] }}</p>
                        <p class="mt-2 font-label text-label-sm font-semibold text-ink">{{ $stat['label'] }}</p>
                        <p class="mt-1 font-body text-[12px] leading-5 text-muted">{{ $stat['note'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Queue --}}
        <section class="rounded-panel-sm border border-border bg-surface shadow-sm" aria-labelledby="queue-heading">
            <div class="flex flex-col gap-4 border-b border-border p-5 sm:p-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0">
                    <h2 id="queue-heading" class="font-title text-title-lg text-ink">Submissions</h2>
                    <p class="mt-1 font-body text-body-sm text-muted">
                        Approvals and rejections happen on the submission page, never from this list.
                    </p>
                </div>

                <nav class="inline-flex w-fit flex-wrap items-center gap-1 rounded-full border border-border bg-soft p-1" aria-label="Filter the queue">
                    @foreach ($filters as $option)
                        @php $isActive = $filter === $option['key']; @endphp
                        <a
                            href="{{ route('admin.verifications.index', array_filter(['filter' => $option['key'] === 'all' ? null : $option['key'], 'q' => $query ?: null])) }}"
                            @if ($isActive) aria-current="true" @endif
                            class="inline-flex min-h-9 items-center gap-1.5 rounded-full px-3.5 py-1.5 font-label text-label-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus {{ $isActive ? 'bg-surface text-ink shadow-sm' : 'text-muted hover:text-ink' }}"
                        >
                            <span>{{ $option['label'] }}</span>
                            <span class="font-mono text-[11px] {{ $isActive ? 'text-primary' : 'text-muted' }} tabular-nums">{{ $option['count'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            @if ($query !== '')
                <p class="border-b border-border px-5 py-3 font-body text-body-sm text-body sm:px-6">
                    Showing results for <span class="font-semibold text-ink">“{{ $query }}”</span>.
                    <a href="{{ route('admin.verifications.index', ['filter' => $filter === 'all' ? null : $filter]) }}" class="ml-1 underline decoration-border-warm underline-offset-4 transition hover:text-ink">Clear search</a>
                </p>
            @endif

            @if ($vendors->isEmpty())
                <div class="flex flex-col items-center gap-3 px-6 py-16 text-center">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-soft text-muted" aria-hidden="true">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <p class="font-title text-title-md text-ink">Nothing matches this filter</p>
                    <p class="max-w-sm font-body text-body-sm text-muted">The queue is clear for that view. Switch back to <span class="font-semibold text-body">All</span> to see every submission.</p>
                    <a href="{{ route('admin.verifications.index') }}" class="mt-1 inline-flex min-h-10 items-center justify-center rounded-full border border-border bg-soft px-4 py-2 font-label text-label-md font-semibold text-ink transition hover:border-border-warm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">Show all submissions</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="verify-table min-w-[860px]">
                        <caption class="sr-only">Submissions waiting for a verification decision</caption>
                        <thead>
                            <tr>
                                <th scope="col">Account</th>
                                <th scope="col">Submitted</th>
                                <th scope="col">Documents</th>
                                <th scope="col">Flags</th>
                                <th scope="col">Status</th>
                                <th scope="col"><span class="sr-only">Action</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vendors as $vendor)
                                <tr data-overdue="{{ $vendor['overdue'] ? 'true' : 'false' }}">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-lime-100 font-label text-label-sm font-bold text-primary" aria-hidden="true">{{ $vendor['initials'] }}</span>
                                            <div class="min-w-0">
                                                <p class="font-label text-label-md font-semibold text-ink">{{ $vendor['name'] }}</p>
                                                <p class="mt-0.5 font-body text-[12px] leading-5 text-muted">
                                                    {{ $vendor['role'] }} · {{ $vendor['category'] }} · {{ $vendor['area'] }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="cell-num font-body text-[13px] leading-5 text-body">{{ $vendor['submitted_label'] }}</p>
                                        <p class="mt-0.5 font-body text-[12px] leading-5 {{ $vendor['overdue'] ? 'text-on-warning-tint' : 'text-muted' }}">
                                            {{ $vendor['age_label'] }}
                                        </p>
                                    </td>
                                    <td>
                                        <p class="cell-num font-body text-[13px] leading-5 text-ink">{{ $vendor['document_count'] }} files</p>
                                        <p class="mt-0.5 max-w-[220px] truncate font-body text-[12px] leading-5 text-muted" title="{{ $vendor['document_labels'] }}">{{ $vendor['document_labels'] }}</p>
                                    </td>
                                    <td>
                                        @if ($vendor['flags'] === [])
                                            <span class="font-body text-[12px] leading-5 text-muted">—</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $priorityChip[$vendor['priority']] ?? $priorityChip['normal'] }}">
                                                <x-icon name="flag" class="h-3 w-3" />
                                                {{ count($vendor['flags']) }} {{ str('flag')->plural(count($vendor['flags'])) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-soft px-2.5 py-1 font-label text-label-sm font-semibold text-body">
                                            <span class="h-1.5 w-1.5 rounded-full bg-warning" aria-hidden="true"></span>
                                            Pending
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.verifications.show', $vendor['id']) }}"
                                           aria-label="Review {{ $vendor['name'] }}"
                                           class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-full border border-border-warm bg-soft px-4 py-2 font-label text-label-md font-semibold text-ink transition hover:border-primary/60 hover:bg-lime-50 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                            <span>Review</span>
                                            <x-icon name="arrow-right" class="h-4 w-4" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="flex flex-col gap-2 border-t border-border px-5 py-4 font-body text-[12px] leading-5 text-muted sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <span>{{ $vendors->count() }} of {{ count($all) }} submissions shown</span>
                <span>Demo data · decisions are not saved</span>
            </div>
        </section>
        </main>
    </div>

    <x-admin.mobile-nav active="verifications" />
@endsection
