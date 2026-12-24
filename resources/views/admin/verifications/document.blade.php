@extends('layouts.admin', [
    'title' => $adminDocument['label'].' — review',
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
    $vendor = $adminVendor;
    $document = $adminDocument;
@endphp

    <x-admin.topbar />

    <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-5 px-4 pb-28 pt-5 md:px-6 lg:flex-row lg:items-start lg:gap-6 lg:pb-10 lg:pt-7">
        <x-admin.sidebar active="verifications" />

        <main class="flex min-w-0 flex-1 flex-col gap-5 lg:gap-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-label text-label-sm font-semibold text-muted">
                <a href="{{ route('admin.verifications.index') }}" class="inline-flex items-center gap-1.5 transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                    <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                    <span>Back to queue</span>
                </a>
                <span aria-hidden="true" class="text-border-warm">/</span>
                <a href="{{ route('admin.verifications.show', $vendor['id']) }}" class="inline-flex items-center gap-1.5 transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                    <span>{{ $vendor['name'] }}</span>
                </a>
                <span aria-hidden="true" class="text-border-warm">/</span>
                <span class="font-mono text-[12px] text-muted">{{ $document['label'] }}</span>
            </nav>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h1 class="font-display text-[26px] font-medium leading-[1.15] tracking-[-0.03em] text-ink sm:text-[32px]">{{ $document['label'] }}</h1>
                    <p class="mt-1.5 font-body text-[13px] leading-5 text-muted">
                        {{ $document['file'] }} · {{ $document['size_label'] }} · uploaded {{ $document['uploaded_label'] }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.verifications.show', $vendor['id']) }}"
                       class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full border border-border-warm bg-soft px-4 py-2 font-label text-label-md font-semibold text-ink transition hover:border-primary/60 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Back to submission</span>
                    </a>
                    <a href="{{ $document['url'] }}" download
                       class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full border border-border bg-surface px-4 py-2 font-label text-label-md font-semibold text-body transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                        <x-icon name="download" class="h-4 w-4" />
                        <span>Download</span>
                    </a>
                </div>
            </div>

            <section class="rounded-panel-sm border border-border bg-surface shadow-sm" aria-label="{{ $document['label'] }} at full size">
                <div class="doc-viewer">
                    <img src="{{ $document['url'] }}" alt="{{ $document['label'] }} uploaded by {{ $vendor['owner'] }}" decoding="async">
                </div>

                <div class="flex flex-col gap-2 border-t border-border p-5 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                    <p class="flex items-start gap-2 font-body text-[13px] leading-5 text-body">
                        <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-muted" />
                        <span>{{ $document['note'] }}</span>
                    </p>
                    <a href="{{ route('admin.verifications.show', $vendor['id']) }}" class="shrink-0 font-label text-label-sm font-semibold text-primary transition hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                        Return to the decision panel
                    </a>
                </div>
            </section>
        </main>
    </div>

    <x-admin.mobile-nav active="verifications" />
@endsection
