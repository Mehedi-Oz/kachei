<x-admin.layouts.app title="Admin console | Kachei" body="bg-surface-secondary text-on-surface-secondary">
    <!-- Dark/Severe Admin Top Bar (no search, no notification bell) -->
      <header class="sticky top-0 z-20 w-full bg-primary-deep text-on-primary-deep border-b border-leaf">
        <div class="w-full max-w-7xl mx-auto px-page-margin min-h-14 py-gutter-xs flex items-center justify-between gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <x-brand.logo class="h-5 w-auto" tone="light" sizes="5rem" />
          </div>
    
          <!-- Account Menu Only -->
          <div class="relative">
            <button type="button" id="account-menu-btn" aria-expanded="false" aria-haspopup="true" class="min-h-11 inline-flex items-center gap-gutter-xs px-gutter-sm py-1 rounded-sm bg-primary text-on-primary-deep border border-leaf focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-surface">
              <span class="font-label text-label-sm" data-design-text-token="label-sm">TI</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">expand_more</span>
            </button>
    
            <div id="account-menu-dropdown" hidden role="menu" class="absolute right-0 mt-2 w-48 bg-surface text-on-surface rounded-sm border border-outline p-gutter-xs flex flex-col gap-gutter-xs z-30">
              <button type="button" data-nav-target="account" class="w-full text-left px-gutter-sm py-2 rounded-sm hover:bg-surface-secondary font-label text-label-md text-on-surface" role="menuitem">
                <span data-design-text-token="label-md">Account &amp; MFA</span>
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
      </header>
    
      <!-- Body: Dark Console Sidebar + Clean Main Area -->
      <div class="flex-1 w-full max-w-7xl mx-auto px-page-margin py-gutter-lg pb-24 lg:pb-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
    
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex lg:col-span-3 flex-col gap-gutter-xs" aria-label="Admin navigation">
          <nav class="bg-primary-deep text-on-primary-deep rounded-sm border border-leaf p-gutter-sm flex flex-col gap-gutter-xs">
            <button type="button" data-nav-item="overview" data-nav-active="bg-primary text-on-primary" data-nav-idle="text-on-primary-deep" class="w-full min-h-11 px-gutter-md py-2 rounded-sm bg-primary text-on-primary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
              <span data-design-text-token="label-md">Overview</span>
            </button>
            <button type="button" data-nav-item="verifications" data-nav-active="bg-primary text-on-primary" data-nav-idle="text-on-primary-deep" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-on-primary-deep hover:bg-primary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
              <span data-design-text-token="label-md">Verifications</span>
            </button>
            <button type="button" data-nav-item="disputes" data-nav-active="bg-primary text-on-primary" data-nav-idle="text-on-primary-deep" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-on-primary-deep hover:bg-primary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">gavel</span>
              <span data-design-text-token="label-md">Disputes</span>
            </button>
            <button type="button" data-nav-item="users" data-nav-active="bg-primary text-on-primary" data-nav-idle="text-on-primary-deep" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-on-primary-deep hover:bg-primary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
              <span data-design-text-token="label-md">Users</span>
            </button>
            <button type="button" data-nav-item="audit" data-nav-active="bg-primary text-on-primary" data-nav-idle="text-on-primary-deep" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-on-primary-deep hover:bg-primary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
              <span data-design-text-token="label-md">Audit log</span>
            </button>
            <button type="button" data-nav-item="account" data-nav-active="bg-primary text-on-primary" data-nav-idle="text-on-primary-deep" class="w-full min-h-11 px-gutter-md py-2 rounded-sm text-on-primary-deep hover:bg-primary font-label text-label-md flex items-center gap-gutter-sm text-left">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">security</span>
              <span data-design-text-token="label-md">Account</span>
            </button>
          </nav>
        </aside>
    
        <!-- Main Content -->
        <main class="lg:col-span-9 flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between gap-gutter-md border-b border-outline pb-gutter-sm">
            <h1 id="section-title" class="font-headline text-headline-md text-on-surface-secondary" data-design-text-token="headline-md">Overview</h1>
            <span class="font-label text-label-sm text-muted" data-design-text-token="label-sm">Admin Console</span>
          </div>
    
          <!-- Section panels; only the active one is visible -->
          @php
              $adminSections = [
                  'overview' => [
                      'icon' => 'terminal',
                      'title' => 'Platform overview',
                      'body' => 'Platform metrics, verification approvals, user management, and audit logs will appear here once wired.',
                  ],
                  'verifications' => [
                      'icon' => 'verified_user',
                      'title' => 'Verification queue',
                      'body' => 'Pending NID and trade-licence reviews will be approved or rejected from here.',
                  ],
                  'disputes' => [
                      'icon' => 'gavel',
                      'title' => 'Disputes',
                      'body' => 'Open booking disputes and SLA breaches will be mediated from here.',
                  ],
                  'users' => [
                      'icon' => 'group',
                      'title' => 'Users',
                      'body' => 'Customer, vendor, and staff accounts will be searchable and manageable from here.',
                  ],
                  'audit' => [
                      'icon' => 'receipt_long',
                      'title' => 'Audit log',
                      'body' => 'Every privileged action and sign-in attempt will be listed here.',
                  ],
                  'account' => [
                      'icon' => 'security',
                      'title' => 'Account & MFA',
                      'body' => 'Your admin credentials, authenticator enrolment, and recovery codes will be managed here.',
                  ],
              ];
          @endphp

          @foreach ($adminSections as $key => $adminSection)
              <section
                  data-dashboard-panel="{{ $key }}"
                  @if ($key !== 'overview') hidden @endif
                  class="bg-surface text-on-surface rounded-sm border border-outline p-gutter-xl flex flex-col items-center justify-center text-center gap-gutter-sm min-h-80"
              >
                  <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">{{ $adminSection['icon'] }}</span>
                  <h2 class="font-headline text-headline-sm text-on-surface" data-panel-title data-design-text-token="headline-sm">
                      {{ $adminSection['title'] }}
                  </h2>
                  <p class="font-body text-body-sm text-ink-secondary max-w-md text-pretty" data-panel-body data-design-text-token="body-sm">
                      {{ $adminSection['body'] }}
                  </p>
              </section>
          @endforeach
        </main>
      </div>
    
      <!-- Mobile Bottom Tab Bar (< 1024px) -->
      <nav class="lg:hidden fixed bottom-0 inset-x-0 z-20 bg-primary-deep text-on-primary-deep border-t border-leaf px-gutter-xs py-1 grid grid-cols-6" aria-label="Mobile admin navigation">
        <button type="button" data-mob-item="overview" data-mob-active="text-on-primary" data-mob-idle="text-on-primary-deep" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-on-primary font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
          <span data-design-text-token="label-sm">Overview</span>
        </button>
        <button type="button" data-mob-item="verifications" data-mob-active="text-on-primary" data-mob-idle="text-on-primary-deep" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-on-primary-deep font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
          <span data-design-text-token="label-sm">Verif.</span>
        </button>
        <button type="button" data-mob-item="disputes" data-mob-active="text-on-primary" data-mob-idle="text-on-primary-deep" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-on-primary-deep font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">gavel</span>
          <span data-design-text-token="label-sm">Disputes</span>
        </button>
        <button type="button" data-mob-item="users" data-mob-active="text-on-primary" data-mob-idle="text-on-primary-deep" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-on-primary-deep font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
          <span data-design-text-token="label-sm">Users</span>
        </button>
        <button type="button" data-mob-item="audit" data-mob-active="text-on-primary" data-mob-idle="text-on-primary-deep" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-on-primary-deep font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
          <span data-design-text-token="label-sm">Audit</span>
        </button>
        <button type="button" data-mob-item="account" data-mob-active="text-on-primary" data-mob-idle="text-on-primary-deep" class="min-h-12 flex flex-col items-center justify-center gap-0.5 text-on-primary-deep font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">security</span>
          <span data-design-text-token="label-sm">Account</span>
        </button>
      </nav>
</x-admin.layouts.app>
