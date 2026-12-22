<x-client-vendor.layouts.app
    title="Create account | Kachei"
    description="Create a Kachei customer or vendor account to book or offer verified local services in Dhaka."
    body="bg-canvas text-ink font-body min-h-screen antialiased selection:bg-primary/15 selection:text-primary"
    page="create-account"
>
    @push('head')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap">
        <link rel="stylesheet" href="/assets/fonts/landing-fonts.css">
    @endpush

    <x-client-vendor.auth.shell mode="register" />
</x-client-vendor.layouts.app>
