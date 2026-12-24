@extends('layouts.admin', [
    'title' => 'Review submission',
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

    $vendor = $adminVendor;
    $documents = $vendor['documents'];

    $priorityChip = [
        'urgent' => 'border-danger/30 bg-danger-tint text-danger',
        'high' => 'border-warning/30 bg-warning-tint text-on-warning-tint',
        'normal' => 'border-border bg-soft text-body',
        'low' => 'border-border bg-soft text-muted',
    ];

    $rejectionReasons = [
        'Photo is blurry or cropped',
        'Name on the document does not match the account',
        'Document has expired',
        'Address proof does not cover the service area',
        'Wrong document type uploaded',
        'Details are unreadable',
    ];
@endphp

    <x-admin.topbar />

    <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-5 px-4 pb-28 pt-5 md:px-6 lg:flex-row lg:items-start lg:gap-6 lg:pb-10 lg:pt-7">
        <x-admin.sidebar active="verifications" />

        <main class="flex min-w-0 flex-1 flex-col gap-5 lg:gap-6">
        <div class="flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-label text-label-sm font-semibold text-muted">
                <a href="{{ route('admin.verifications.index') }}" class="inline-flex items-center gap-1.5 transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                    <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                    <span>Back to queue</span>
                </a>
                <span aria-hidden="true" class="text-border-warm">/</span>
                <span class="font-mono text-[12px] text-muted">{{ $vendor['id'] }}</span>
            </nav>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-4">
                    <span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-lime-100 font-display text-title-lg font-semibold text-primary" aria-hidden="true">{{ $vendor['initials'] }}</span>
                    <div class="min-w-0">
                        <h1 class="font-display text-[28px] font-medium leading-[1.15] tracking-[-0.03em] text-ink sm:text-[34px]">{{ $vendor['name'] }}</h1>
                        <p class="mt-1 font-body text-[14px] leading-6 text-body">
                            {{ $vendor['role'] }} · {{ $vendor['category'] }} · {{ $vendor['area'] }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 font-label text-label-sm font-semibold {{ $priorityChip[$vendor['priority']] ?? $priorityChip['normal'] }}">
                        <x-icon name="flag" class="h-3.5 w-3.5" />
                        <span class="capitalize">{{ $vendor['priority'] }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface px-3 py-1.5 font-label text-label-sm font-semibold text-body">
                        <span class="h-1.5 w-1.5 rounded-full bg-warning" aria-hidden="true"></span>
                        Pending review
                    </span>
                </div>
            </div>
        </div>

        @if ($vendor['flags'] !== [])
            <div role="note" class="flex flex-col gap-2 rounded-panel-sm border border-warning/30 bg-warning-tint p-4 sm:flex-row sm:items-start sm:gap-3">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-canvas/40 text-on-warning-tint" aria-hidden="true">
                    <x-icon name="alert-circle" class="h-4 w-4" />
                </span>
                <div class="min-w-0">
                    <p class="font-label text-label-md font-semibold text-on-warning-tint">Read before deciding</p>
                    <ul class="mt-1 flex list-disc flex-col gap-1 pl-4 font-body text-[13px] leading-5 text-on-warning-tint/90">
                        @foreach ($vendor['flags'] as $flag)
                            <li>{{ $flag }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(340px,400px)] xl:items-start xl:gap-6">
            <div class="flex min-w-0 flex-col gap-5">

                {{-- Documents --}}
                <section class="rounded-panel-sm border border-border bg-surface shadow-sm" aria-labelledby="documents-heading">
                    <div class="flex flex-col gap-2 border-b border-border p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">
                        <div class="min-w-0">
                            <h2 id="documents-heading" class="font-title text-title-lg text-ink">Uploaded documents</h2>
                            <p class="mt-1 font-body text-body-sm text-muted">Open each file and read the details before you approve.</p>
                        </div>
                        <span class="shrink-0 font-mono text-[12px] text-muted tabular-nums">{{ $vendor['document_count'] }} files · {{ $vendor['document_total'] }}</span>
                    </div>

                    <div class="flex flex-col divide-y divide-border">
                        @foreach ($documents as $index => $document)
                            <article class="p-5 sm:p-6">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-soft text-primary" aria-hidden="true">
                                            <x-icon name="file-text" class="h-[18px] w-[18px]" />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-label text-label-md font-semibold text-ink">{{ $document['label'] }}</p>
                                            <p class="mt-0.5 font-body text-[12px] leading-5 text-muted">
                                                {{ $document['file'] }} · {{ $document['size_label'] }} · uploaded {{ $document['uploaded_label'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-soft px-2.5 py-1 font-label text-label-sm font-semibold text-body">
                                            <span class="h-1.5 w-1.5 rounded-full bg-warning" aria-hidden="true"></span>
                                            Awaiting check
                                        </span>
                                        <a href="{{ route('admin.verifications.document', [$vendor['id'], $document['key']]) }}"
                                           class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-full border border-border-warm bg-soft px-3.5 py-1.5 font-label text-label-sm font-semibold text-ink transition hover:border-primary/60 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                            <x-icon name="maximize" class="h-3.5 w-3.5" />
                                            <span>Open full size</span>
                                        </a>
                                        <a href="{{ $document['url'] }}" download
                                           class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-full border border-border bg-surface px-3.5 py-1.5 font-label text-label-sm font-semibold text-body transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                            <x-icon name="download" class="h-3.5 w-3.5" />
                                            <span>Download</span>
                                        </a>
                                    </div>
                                </div>

                                <a href="{{ route('admin.verifications.document', [$vendor['id'], $document['key']]) }}" class="doc-frame mt-4" aria-label="Open {{ $document['label'] }} at full size">
                                    <img src="{{ $document['url'] }}" alt="{{ $document['label'] }} uploaded by {{ $vendor['owner'] }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" decoding="async">
                                </a>

                                <p class="mt-3 flex items-start gap-2 font-body text-[13px] leading-5 text-body">
                                    <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-muted" />
                                    <span>{{ $document['note'] }}</span>
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>

                {{-- Profile --}}
                <section class="rounded-panel-sm border border-border bg-surface shadow-sm" aria-labelledby="profile-heading">
                    <div class="border-b border-border p-5 sm:p-6">
                        <h2 id="profile-heading" class="font-title text-title-lg text-ink">Profile</h2>
                        <p class="mt-1 font-body text-body-sm text-muted">Compare the account details against the documents.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-0 sm:grid-cols-2 sm:divide-x sm:divide-border">
                        <dl class="flex flex-col divide-y divide-border p-5 sm:p-6">
                            @foreach ([
                                ['Account holder', $vendor['owner']],
                                ['Account ID', $vendor['id']],
                                ['Category', $vendor['category']],
                                ['Member since', $vendor['member_since']],
                            ] as [$label, $value])
                                <div class="flex items-start justify-between gap-4 py-2.5 first:pt-0 last:pb-0">
                                    <dt class="font-body text-body-sm text-muted">{{ $label }}</dt>
                                    <dd class="text-right font-label text-label-md font-semibold text-ink">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <dl class="flex flex-col divide-y divide-border border-t border-border p-5 sm:border-t-0 sm:p-6">
                            <div class="flex items-start justify-between gap-4 py-2.5 first:pt-0 last:pb-0">
                                <dt class="font-body text-body-sm text-muted">Phone</dt>
                                <dd class="text-right font-mono text-[13px] text-ink">{{ $vendor['phone_masked'] }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-2.5 first:pt-0 last:pb-0">
                                <dt class="font-body text-body-sm text-muted">Email</dt>
                                <dd class="text-right font-mono text-[13px] text-ink">{{ $vendor['email_masked'] }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-2.5 first:pt-0 last:pb-0">
                                <dt class="font-body text-body-sm text-muted">Service area</dt>
                                <dd class="text-right font-label text-label-md font-semibold text-ink">{{ implode(', ', $vendor['coverage']) }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-2.5 first:pt-0 last:pb-0">
                                <dt class="font-body text-body-sm text-muted">Submitted</dt>
                                <dd class="text-right font-label text-label-md font-semibold text-ink">{{ $vendor['submitted_label'] }}</dd>
                            </div>
                        </dl>
                    </div>

                    @if ($vendor['services'] !== [])
                        <div class="border-t border-border p-5 sm:p-6">
                            <p class="font-label text-label-sm font-semibold text-muted">Listed services</p>
                            <ul class="mt-2 flex flex-wrap gap-2">
                                @foreach ($vendor['services'] as $service)
                                    <li class="inline-flex items-center rounded-full border border-border bg-soft px-3 py-1 font-body text-[12px] leading-5 text-body">{{ $service }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <p class="border-t border-border p-5 font-body text-[13px] leading-6 text-body sm:p-6">{{ $vendor['bio'] }}</p>
                </section>

                {{-- History --}}
                <section class="rounded-panel-sm border border-border bg-surface shadow-sm" aria-labelledby="history-heading">
                    <div class="border-b border-border p-5 sm:p-6">
                        <h2 id="history-heading" class="font-title text-title-lg text-ink">Submission history</h2>
                        <p class="mt-1 font-body text-body-sm text-muted">Everything that happened on this account so far.</p>
                    </div>

                    <ol class="flex flex-col gap-5 p-5 sm:p-6">
                        @foreach (array_reverse($vendor['history']) as $entry)
                            @php $tone = $entry['tone'] ?? 'default'; @endphp
                            <li class="verify-timeline">
                                <div class="verify-timeline-item" data-tone="{{ $tone }}">
                                    <p class="font-label text-label-md font-semibold text-ink">{{ $entry['event'] }}</p>
                                    <p class="mt-0.5 font-body text-[12px] leading-5 text-muted">
                                        {{ $entry['actor'] }} · {{ AdminVerificationDemo::submittedLabel($entry['at']) }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>

            {{-- Decision rail --}}
            <aside class="verify-rail" aria-labelledby="decision-heading">
                <section class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 id="decision-heading" class="font-title text-title-lg text-ink">Decision</h2>
                            <p class="mt-1 font-body text-[13px] leading-5 text-muted">Read every document first. Each action is recorded against your name.</p>
                        </div>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-lime-50 text-primary" aria-hidden="true">
                            <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <div class="mt-5 flex flex-col gap-2.5 rounded-xl border border-border bg-canvas/60 p-3.5">
                        @foreach ($vendor['checks'] as $check)
                            <p class="flex items-start gap-2 font-body text-[13px] leading-5 text-body">
                                <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full border border-border-warm text-muted" aria-hidden="true">
                                    <span class="h-1 w-1 rounded-full bg-current"></span>
                                </span>
                                <span>{{ $check }}</span>
                            </p>
                        @endforeach
                    </div>

                    <form id="verification-decision" class="mt-5 flex flex-col gap-4" novalidate data-demo-decision>
                        <div class="flex flex-col gap-2">
                            <button type="submit" value="approve" name="decision"
                                    class="verify-action inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-label-md font-semibold text-on-primary transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                <x-icon name="check" class="h-4 w-4" />
                                <span>Approve verification</span>
                            </button>
                            <p class="text-center font-body text-[12px] leading-5 text-muted">Grants the verified badge and unblocks bookings.</p>
                        </div>

                        <div class="border-t border-border pt-4">
                            <label for="rejection-reason" class="font-label text-label-sm font-semibold text-ink">Reject with a reason</label>
                            <p class="mt-1 font-body text-[12px] leading-5 text-muted">The vendor sees this message, so keep it specific and actionable.</p>

                            <select id="rejection-preset" name="rejection_preset" data-reject-preset class="verify-field mt-2.5">
                                <option value="">Choose a common reason…</option>
                                @foreach ($rejectionReasons as $reason)
                                    <option value="{{ $reason }}">{{ $reason }}</option>
                                @endforeach
                                <option value="custom">Something else</option>
                            </select>

                            <textarea id="rejection-reason" name="rejection_reason" rows="3" data-reject-reason class="verify-field mt-2.5" placeholder="Explain what needs fixing and how to resubmit." aria-describedby="rejection-help"></textarea>
                            <p id="rejection-help" data-reject-help class="mt-1.5 font-body text-[12px] leading-5 text-muted">A reason is required before this can be sent.</p>

                            <button type="submit" value="reject" name="decision"
                                    class="verify-action mt-2.5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-border-warm bg-soft px-5 py-2.5 font-label text-label-md font-semibold text-ink transition hover:border-danger/50 hover:bg-danger-tint hover:text-danger focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                <x-icon name="x" class="h-4 w-4" />
                                <span>Reject submission</span>
                            </button>
                        </div>

                        <div class="border-t border-border pt-4">
                            <label for="suspension-reason" class="font-label text-label-sm font-semibold text-danger">Suspend or ban this account</label>
                            <p class="mt-1 font-body text-[12px] leading-5 text-muted">Ends access immediately. Only for suspected fraud or repeated violations, and reversible by a second admin.</p>

                            <select id="suspension-reason" name="suspension_reason" data-ban-reason class="verify-field mt-2.5">
                                <option value="Suspected document fraud">Suspected document fraud</option>
                                <option value="Repeated policy violations">Repeated policy violations</option>
                                <option value="Harassment reported by customers">Harassment reported by customers</option>
                                <option value="Account takeover suspected">Account takeover suspected</option>
                            </select>

                            <button type="submit" value="suspend" name="decision"
                                    class="verify-action mt-2.5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-danger/30 bg-danger-tint px-5 py-2.5 font-label text-label-md font-semibold text-danger transition hover:bg-danger/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                <x-icon name="ban" class="h-4 w-4" />
                                <span>Suspend account</span>
                            </button>
                        </div>
                    </form>

                    <p role="status" aria-live="polite" data-demo-status hidden class="mt-4 rounded-xl border border-primary/30 bg-lime-50 p-3 font-body text-[13px] leading-5 text-primary"></p>

                    <p class="mt-4 flex items-start gap-2 border-t border-border pt-4 font-body text-[12px] leading-5 text-muted">
                        <x-icon name="lock" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                        <span>Support staff can open submissions but never decide on them. Every decision is written to the audit log.</span>
                    </p>
                </section>

                <section class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <h2 class="font-title text-title-md text-ink">Need a second opinion?</h2>
                    <p class="mt-1 font-body text-[13px] leading-5 text-muted">Hand this submission to a senior reviewer without leaving the page.</p>
                    <a href="{{ route('admin.verifications.index') }}" class="mt-3 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full border border-border bg-soft px-4 py-2 font-label text-label-md font-semibold text-ink transition hover:border-border-warm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Back to the queue</span>
                    </a>
                </section>
            </aside>
        </div>
        </main>
    </div>

    <x-admin.mobile-nav active="verifications" />
@endsection

@push('scripts')
<script>
    (() => {
        const form = document.querySelector('[data-demo-decision]');
        if (!form) {
            return;
        }

        const preset = form.querySelector('[data-reject-preset]');
        const reason = form.querySelector('[data-reject-reason]');
        const help = form.querySelector('[data-reject-help]');
        const banReason = form.querySelector('[data-ban-reason]');
        const status = document.querySelector('[data-demo-status]');
        const actions = Array.from(form.querySelectorAll('button[type="submit"]'));

        preset?.addEventListener('change', () => {
            if (preset.value && preset.value !== 'custom' && reason) {
                reason.value = preset.value;
            }
        });

        const say = (message, tone) => {
            if (!status) {
                return;
            }

            status.hidden = false;
            status.textContent = message;
            status.classList.toggle('border-primary/30', tone === 'ok');
            status.classList.toggle('bg-lime-50', tone === 'ok');
            status.classList.toggle('text-primary', tone === 'ok');
            status.classList.toggle('border-danger/30', tone === 'danger');
            status.classList.toggle('bg-danger-tint', tone === 'danger');
            status.classList.toggle('text-danger', tone === 'danger');
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const decision = event.submitter?.value;
            const label = event.submitter?.querySelector('span')?.textContent?.trim() ?? 'Decision';

            if (decision === 'reject' && !(reason?.value.trim())) {
                if (help) {
                    help.textContent = 'Add a reason before rejecting — the vendor needs to know what to fix.';
                    help.classList.remove('text-muted');
                    help.classList.add('text-danger');
                }
                reason?.focus();
                return;
            }

            if (help) {
                help.textContent = 'A reason is required before this can be sent.';
                help.classList.add('text-muted');
                help.classList.remove('text-danger');
            }

            actions.forEach((button) => button.setAttribute('aria-disabled', 'true'));

            if (decision === 'suspend') {
                say(`${label} staged with "${banReason?.value}". Nothing is saved — this is demo data.`, 'danger');
                return;
            }

            if (decision === 'reject') {
                say(`${label}: the vendor would be emailed "${reason?.value.trim()}". Nothing is saved — this is demo data.`, 'ok');
                return;
            }

            say(`${label} recorded (demo only). In production this redirects to the queue with the badge granted.`, 'ok');
        });
    })();
</script>
@endpush
