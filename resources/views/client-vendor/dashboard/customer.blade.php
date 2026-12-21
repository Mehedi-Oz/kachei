<x-client-vendor.layouts.app title="Your dashboard | Kachei" body="bg-sand-paper text-on-sand-paper" page="dashboard">
    <!-- Top Bar -->
      <header class="sticky top-0 z-20 w-full bg-surface text-on-surface border-b border-outline-variant">
        <div class="w-full max-w-7xl mx-auto px-page-margin min-h-16 py-gutter-sm flex items-center justify-between gap-gutter-md">
          <!-- Logo -->
          <a href="/" class="inline-flex items-center shrink-0 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
            <x-brand.logo class="h-5 w-auto" sizes="5rem" />
          </a>
    
          <!-- Search Field (reused shape from landing page) -->
          <div class="hidden md:flex flex-1 max-w-md relative">
            <span class="material-symbols-outlined text-title-md text-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
            <input type="search" aria-label="Search services or bookings" data-i18n-placeholder="search_placeholder" placeholder="Search electrician, plumber, area..." class="w-full min-h-11 pl-10 pr-gutter-md py-2 rounded-sm bg-sand-paper text-on-sand-paper border border-outline placeholder:text-muted font-body text-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
          </div>
    
          <!-- Right Controls: Notification Bell, Language Toggle, Account Menu -->
          <div class="flex items-center gap-gutter-sm shrink-0">
            <button type="button" aria-label="Notifications" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full bg-surface-secondary border border-outline-variant text-ink-secondary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
            </button>
    
            <!-- Bilingual Toggle -->
            <div class="inline-flex items-center rounded-full bg-surface-secondary border border-outline-variant p-1" role="group" aria-label="Language switcher">
              <button type="button" data-lang-btn="en" class="px-gutter-sm py-1 rounded-full bg-surface text-on-surface font-label text-label-sm transition-colors duration-state-change" data-design-text-token="label-sm">EN</button>
              <button type="button" data-lang-btn="bn" class="px-gutter-sm py-1 rounded-full text-muted hover:text-on-surface font-label text-label-sm transition-colors duration-state-change" data-design-text-token="label-sm">বাংলা</button>
            </div>
    
            <!-- Account Menu -->
            <div class="relative">
              <button type="button" id="account-menu-btn" aria-expanded="false" aria-haspopup="true" class="min-h-11 inline-flex items-center gap-gutter-xs pl-1.5 pr-gutter-sm py-1 rounded-full bg-surface-secondary border border-outline-variant hover:border-outline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span class="w-8 h-8 rounded-full bg-primary text-on-primary font-label text-label-sm inline-flex items-center justify-center" data-design-text-token="label-sm">NJ</span>
                <span class="material-symbols-outlined text-title-md text-ink-secondary" aria-hidden="true">expand_more</span>
              </button>
    
              <div id="account-menu-dropdown" hidden role="menu" class="absolute right-0 mt-2 w-48 bg-surface text-on-surface rounded-md border border-outline-variant p-gutter-xs flex flex-col gap-gutter-xs z-30">
                <button type="button" data-nav-target="account" class="w-full text-left px-gutter-sm py-2 rounded-sm hover:bg-surface-secondary font-label text-label-md text-on-surface flex items-center gap-gutter-sm" role="menuitem">
                  <span class="material-symbols-outlined text-title-md text-ink-secondary" aria-hidden="true">person</span>
                  <span data-i18n="menu_profile" data-design-text-token="label-md">Profile</span>
                </button>
                <button type="button" data-nav-target="account" class="w-full text-left px-gutter-sm py-2 rounded-sm hover:bg-surface-secondary font-label text-label-md text-on-surface flex items-center gap-gutter-sm" role="menuitem">
                  <span class="material-symbols-outlined text-title-md text-ink-secondary" aria-hidden="true">settings</span>
                  <span data-i18n="menu_settings" data-design-text-token="label-md">Settings</span>
                </button>
                <div class="border-t border-outline-variant my-0.5"></div>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="w-full text-left px-gutter-sm py-2 rounded-sm hover:bg-surface-secondary font-label text-label-md text-danger flex items-center gap-gutter-sm" role="menuitem">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span data-i18n="menu_logout" data-design-text-token="label-md">Log out</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </header>
    
      <!-- Body: Desktop Sidebar + Main Content -->
      <div class="flex-1 w-full max-w-7xl mx-auto px-page-margin py-gutter-lg pb-24 lg:pb-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
    
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex lg:col-span-3 flex-col gap-gutter-xs" aria-label="Dashboard navigation">
          <nav class="bg-surface text-on-surface rounded-md border border-outline-variant p-gutter-sm flex flex-col gap-gutter-xs">
            <button type="button" data-nav-item="overview" class="w-full min-h-11 px-gutter-md py-2 rounded-sm bg-accent-soft text-on-accent-soft font-label text-label-md flex items-center gap-gutter-sm text-left transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">home</span>
              <span data-i18n="nav_overview" data-design-text-token="label-md">Overview</span>
            </button>
            <button type="button" data-nav-item="bookings" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
              <span data-i18n="nav_bookings" data-design-text-token="label-md">Bookings</span>
            </button>
            <button type="button" data-nav-item="messages" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble_outline</span>
              <span data-i18n="nav_messages" data-design-text-token="label-md">Messages</span>
            </button>
            <button type="button" data-nav-item="reviews" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">star_outline</span>
              <span data-i18n="nav_reviews" data-design-text-token="label-md">Reviews</span>
            </button>
            <button type="button" data-nav-item="account" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-ink-secondary hover:bg-surface-secondary font-label text-label-md flex items-center gap-gutter-sm text-left transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
              <span data-i18n="nav_account" data-design-text-token="label-md">Account</span>
            </button>
          </nav>
        </aside>
    
        <!-- Main Content Zone -->
        <main class="lg:col-span-9 flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <h1 id="page-greeting" class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-sand-paper text-balance" data-design-text-token="headline-lg">
              Welcome back, {{ auth()->user()?->name ?? 'Nusrat' }}
            </h1>
            <p id="section-subtitle" class="font-body text-body-md text-ink-secondary" data-design-text-token="body-md">
              Overview of your local service activity.
            </p>
          </div>

          @php
              /** @var array<string, array{icon: string, title: string, body: string, sub: string}> $sections */
              $sections = [
                  'overview' => [
                      'icon' => 'event_available',
                      'sub' => 'Overview of your local service activity.',
                      'title' => 'Nothing here yet',
                      'body' => 'Your bookings will show up here once you request or schedule a service.',
                  ],
                  'bookings' => [
                      'icon' => 'calendar_month',
                      'sub' => 'Upcoming and past service requests.',
                      'title' => 'No bookings yet',
                      'body' => 'Your scheduled and completed bookings will appear here.',
                  ],
                  'messages' => [
                      'icon' => 'chat_bubble_outline',
                      'sub' => 'Conversations with local professionals and customers.',
                      'title' => 'No messages yet',
                      'body' => 'Direct messages for active bookings will show up here.',
                  ],
                  'reviews' => [
                      'icon' => 'star_outline',
                      'sub' => 'Ratings and feedback from completed jobs.',
                      'title' => 'No reviews yet',
                      'body' => 'Reviews from verified bookings will appear here.',
                  ],
                  'account' => [
                      'icon' => 'manage_accounts',
                      'sub' => 'Profile, contact details, and preferences.',
                      'title' => 'Account settings',
                      'body' => 'Profile and notification controls will be wired here.',
                  ],
              ];
          @endphp

          @foreach ($sections as $key => $section)
              <section
                  data-dashboard-panel="{{ $key }}"
                  data-subtitle="{{ $section['sub'] }}"
                  @if ($key !== 'overview') hidden @endif
                  class="bg-surface text-on-surface rounded-lg border border-outline-variant p-gutter-xl flex flex-col items-center justify-center text-center gap-gutter-md min-h-80"
              >
                  <div class="w-12 h-12 rounded-full bg-accent-soft text-primary flex items-center justify-center">
                      <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $section['icon'] }}</span>
                  </div>
                  <div class="flex flex-col gap-gutter-xs max-w-md">
                      <h2 class="font-headline text-headline-sm text-on-surface" data-panel-title data-design-text-token="headline-sm">
                          {{ $section['title'] }}
                      </h2>
                      <p class="font-body text-body-sm text-ink-secondary text-pretty" data-panel-body data-design-text-token="body-sm">
                          {{ $section['body'] }}
                      </p>
                  </div>
              </section>
          @endforeach
        </main>
      </div>
    
      <!-- Mobile Bottom Tab Bar (< 1024px) -->
      <nav class="lg:hidden fixed bottom-0 inset-x-0 z-20 bg-surface border-t border-outline-variant px-gutter-xs py-1 grid grid-cols-5" aria-label="Mobile navigation">
        <button type="button" data-mob-item="overview" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-primary font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">home</span>
          <span data-i18n="nav_overview" data-design-text-token="label-sm">Overview</span>
        </button>
        <button type="button" data-mob-item="bookings" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
          <span data-i18n="nav_bookings" data-design-text-token="label-sm">Bookings</span>
        </button>
        <button type="button" data-mob-item="messages" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat_bubble_outline</span>
          <span data-i18n="nav_messages" data-design-text-token="label-sm">Messages</span>
        </button>
        <button type="button" data-mob-item="reviews" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">star_outline</span>
          <span data-i18n="nav_reviews" data-design-text-token="label-sm">Reviews</span>
        </button>
        <button type="button" data-mob-item="account" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-muted font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
          <span data-i18n="nav_account" data-design-text-token="label-sm">Account</span>
        </button>
      </nav>
</x-client-vendor.layouts.app>
