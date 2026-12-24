@extends('layouts.support', [
    'title' => 'Support workspace | Kachei',
    'body' => 'bg-sand-paper text-on-sand-paper',
])

@section('content')
<!-- Plain Support Workspace Top Bar (no search bar) -->
      <header class="sticky top-0 z-20 w-full bg-surface text-on-surface border-b border-outline">
        <div class="w-full max-w-7xl mx-auto px-page-margin min-h-14 py-gutter-xs flex items-center justify-between gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <x-brand-logo class="h-5 w-auto" sizes="5rem" />
            <span class="font-label text-label-sm text-ink-secondary" data-design-text-token="label-sm">Support</span>
          </div>
    
          <div class="flex items-center gap-gutter-sm shrink-0">
            <button type="button" aria-label="Notifications" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-sm bg-surface-secondary border border-outline text-ink-secondary hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
            </button>
    
            <div class="relative">
              <button type="button" id="account-menu-btn" aria-expanded="false" aria-haspopup="true" class="min-h-11 inline-flex items-center gap-gutter-xs px-gutter-sm py-1 rounded-sm bg-surface-secondary border border-outline text-on-surface-secondary hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <span class="font-label text-label-sm" data-design-text-token="label-sm">RK</span>
                <span class="material-symbols-outlined text-title-md text-ink-secondary" aria-hidden="true">expand_more</span>
              </button>
    
              <div id="account-menu-dropdown" hidden role="menu" class="absolute right-0 mt-2 w-44 bg-surface text-on-surface rounded-sm border border-outline p-gutter-xs flex flex-col gap-gutter-xs z-30">
                <button type="button" data-nav-target="account" class="w-full text-left px-gutter-sm py-2 rounded-sm hover:bg-surface-secondary font-label text-label-md text-on-surface" role="menuitem">
                  <span data-design-text-token="label-md">Account</span>
                </button>
                <div class="border-t border-outline-variant my-0.5"></div>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="w-full text-left px-gutter-sm py-2 rounded-sm hover:bg-surface-secondary font-label text-label-md text-danger" role="menuitem">
                    <span data-design-text-token="label-md">Sign out</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </header>
    
      <!-- Body: Sidebar + Dense Workspace Main -->
      <div class="flex-1 w-full max-w-7xl mx-auto px-page-margin py-gutter-lg pb-24 lg:pb-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
    
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex lg:col-span-3 flex-col gap-gutter-xs" aria-label="Support navigation">
          <nav class="bg-surface text-on-surface rounded-md border border-outline p-gutter-sm flex flex-col gap-gutter-xs">
            <button type="button" data-nav-item="today" data-nav-active="bg-surface-secondary text-on-surface border border-outline" data-nav-idle="text-ink-secondary" class="w-full min-h-11 px-gutter-md py-2 rounded-sm bg-surface-secondary text-on-surface font-label text-label-md flex items-center gap-gutter-sm text-left border border-outline">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">today</span>
              <span data-design-text-token="label-md">Today</span>
            </button>
            <button type="button" data-nav-item="queues" data-nav-active="bg-surface-secondary text-on-surface border border-outline" data-nav-idle="text-ink-secondary" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">inbox</span>
              <span data-design-text-token="label-md">Queues</span>
            </button>
            <button type="button" data-nav-item="users" data-nav-active="bg-surface-secondary text-on-surface border border-outline" data-nav-idle="text-ink-secondary" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
              <span data-design-text-token="label-md">Users</span>
            </button>
            <button type="button" data-nav-item="account" data-nav-active="bg-surface-secondary text-on-surface border border-outline" data-nav-idle="text-ink-secondary" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
              <span data-design-text-token="label-md">Account</span>
            </button>
          </nav>
        </aside>
    
        <!-- Main Content -->
        <main class="lg:col-span-9 flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between gap-gutter-md border-b border-outline pb-gutter-sm">
            <h1 id="section-title" class="font-headline text-headline-md text-on-sand-paper" data-design-text-token="headline-md">Today</h1>
            <span class="font-label text-label-sm text-muted tabular-nums" data-design-text-token="label-sm">Shift: 09:00–17:00 (Dhaka)</span>
          </div>
    
          <!-- Today View: Two Empty Queue Cards -->
          <div id="sup-today-cards" data-dashboard-panel="today" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-stretch">
            <section class="bg-surface text-on-surface rounded-md border border-outline p-gutter-lg flex flex-col justify-between gap-gutter-md min-h-56">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Verification &amp; Dispute Queue</span>
                <span class="material-symbols-outlined text-title-md text-muted" aria-hidden="true">fact_check</span>
              </div>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                No queue items loaded yet. Pending NID checks and open disputes will appear here once wired.
              </p>
            </section>
    
            <section class="bg-surface text-on-surface rounded-md border border-outline p-gutter-lg flex flex-col justify-between gap-gutter-md min-h-56">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Booking Support Chats</span>
                <span class="material-symbols-outlined text-title-md text-muted" aria-hidden="true">forum</span>
              </div>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                No active threads yet. Unread customer and vendor chats will populate here.
              </p>
            </section>
          </div>
    
          <!-- Stub Cards for Queues / Users / Account -->
          @php
              $supportSections = [
                  'queues' => ['title' => 'Queues', 'body' => 'Placeholder section — disputes, verifications, and chat queues will be added here.'],
                  'users' => ['title' => 'Users', 'body' => 'Placeholder section — customer and vendor accounts will be listed here.'],
                  'account' => ['title' => 'Account', 'body' => 'Placeholder section — your support profile and preferences will be managed here.'],
              ];
          @endphp

          @foreach ($supportSections as $key => $supportSection)
              <section
                  data-dashboard-panel="{{ $key }}"
                  hidden
                  class="bg-surface text-on-surface rounded-md border border-outline p-gutter-xl flex flex-col items-center justify-center text-center gap-gutter-sm min-h-64"
              >
                  <h2 class="font-headline text-headline-sm text-on-surface" data-panel-title data-design-text-token="headline-sm">{{ $supportSection['title'] }}</h2>
                  <p class="font-body text-body-sm text-ink-secondary max-w-md text-pretty" data-panel-body data-design-text-token="body-sm">
                      {{ $supportSection['body'] }}
                  </p>
              </section>
          @endforeach
        </main>
      </div>
    
      <!-- Mobile Bottom Tab Bar (< 1024px) -->
      <nav class="lg:hidden fixed bottom-0 inset-x-0 z-20 bg-surface border-t border-outline px-gutter-xs py-1 grid grid-cols-4" aria-label="Mobile support navigation">
        <button type="button" data-mob-item="today" data-mob-active="text-primary" data-mob-idle="text-muted" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-primary font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">today</span>
          <span data-design-text-token="label-sm">Today</span>
        </button>
        <button type="button" data-mob-item="queues" data-mob-active="text-primary" data-mob-idle="text-muted" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">inbox</span>
          <span data-design-text-token="label-sm">Queues</span>
        </button>
        <button type="button" data-mob-item="users" data-mob-active="text-primary" data-mob-idle="text-muted" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
          <span data-design-text-token="label-sm">Users</span>
        </button>
        <button type="button" data-mob-item="account" data-mob-active="text-primary" data-mob-idle="text-muted" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
          <span data-design-text-token="label-sm">Account</span>
        </button>
      </nav>
@endsection
