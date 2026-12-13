<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f7f2">
        <meta name="description" content="Find reliable local professionals for the jobs that keep life moving. Kachei brings customers and service providers together.">

        <title>Kachei — Local services, made easier</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="kachei-page">
        <a class="skip-link" href="#main">Skip to content</a>

        <header class="site-header" id="top">
            <div class="page-container header-inner">
                <a class="brand" href="#top" aria-label="Kachei home">
                    <span class="brand-mark" aria-hidden="true">k</span>
                    <span>Kachei</span>
                </a>

                <nav class="desktop-nav" aria-label="Main navigation">
                    <a href="#services">Services</a>
                    <a href="#how-it-works">How it works</a>
                    <a href="#for-providers">For professionals</a>
                </nav>

                <a class="button button-dark header-cta" href="#for-providers">
                    Offer a service
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none">
                        <path d="M4.5 10h11m-4.5-4.5L15.5 10 11 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <details class="mobile-nav">
                    <summary aria-label="Open navigation menu">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </summary>
                    <nav class="mobile-nav-panel" aria-label="Mobile navigation">
                        <a href="#services">Services</a>
                        <a href="#how-it-works">How it works</a>
                        <a href="#for-providers">For professionals</a>
                    </nav>
                </details>
            </div>
        </header>

        <main id="main">
            <section class="hero-section">
                <div class="page-container hero-grid">
                    <div class="hero-copy">
                        <p class="eyebrow"><span aria-hidden="true"></span> Local services, made easier</p>
                        <h1>Good help.<br><em>Close to home.</em></h1>
                        <p class="hero-description">
                            Find the right local professional for the jobs that keep life moving.
                            Kachei is being built to bring customers and service providers together,
                            with a clearer path from finding a service to arranging a booking.
                        </p>
                        <div class="hero-actions">
                            <a class="button button-primary" href="#services">
                                Explore services
                                <svg aria-hidden="true" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.5 10h11m-4.5-4.5L15.5 10 11 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <a class="text-link" href="#how-it-works">See how it works</a>
                        </div>
                        <p class="hero-footnote">
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="none">
                                <path d="M16 8.3c0 4.2-6 9-6 9s-6-4.8-6-9a6 6 0 1 1 12 0Z" stroke="currentColor" stroke-width="1.5"/>
                                <circle cx="10" cy="8" r="2" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                            Built around the people and services in your community
                        </p>
                    </div>

                    <div class="hero-visual">
                        <div class="hero-photo">
                            <img
                                src="https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&amp;fit=crop&amp;w=1400&amp;q=85"
                                alt="A male electrician repairing an electrical panel"
                                fetchpriority="high"
                            >
                            <div class="photo-shade" aria-hidden="true"></div>
                            <div class="photo-note">
                                <span class="photo-note-label">A little more peace of mind</span>
                                <span class="photo-note-copy">For the things<br>that matter at home.</span>
                            </div>
                        </div>
                        <div class="hero-stamp" aria-hidden="true">
                            <span>GOOD WORK</span>
                            <span>STARTS</span>
                            <span>NEARBY</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="services-section" id="services">
                <div class="page-container">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow"><span aria-hidden="true"></span> Everyday help, all in one place</p>
                            <h2>For the jobs big<br class="desktop-break"> and small.</h2>
                        </div>
                        <p class="section-intro">
                            From a quick fix at home to a skill you want to learn, Kachei is being
                            designed to make local services easier to find and compare.
                        </p>
                    </div>

                    <div class="service-grid">
                        <article class="service-card service-card-featured">
                            <span class="service-number">01</span>
                            <div>
                                <h3>Home repairs</h3>
                                <p>Get help with the things that need fixing.</p>
                            </div>
                            <svg aria-hidden="true" viewBox="0 0 48 48" fill="none">
                                <path d="m29.8 9.2 9 9-17.2 17.2-9-9L29.8 9.2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                <path d="m26.7 12.3 9 9M12.6 26.4l9 9M10 38l4.8-4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </article>
                        <article class="service-card">
                            <span class="service-number">02</span>
                            <div>
                                <h3>Cleaning</h3>
                                <p>Make room for a fresher start.</p>
                            </div>
                            <svg aria-hidden="true" viewBox="0 0 48 48" fill="none">
                                <path d="m17 37 9-23m4-6 2 4m4 2-4 2m-5-8 1 5M11 37h26" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </article>
                        <article class="service-card">
                            <span class="service-number">03</span>
                            <div>
                                <h3>Tutoring</h3>
                                <p>Find support for the next step in learning.</p>
                            </div>
                            <svg aria-hidden="true" viewBox="0 0 48 48" fill="none">
                                <path d="m8 17 16-8 16 8-16 8-16-8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                <path d="M14 20v9c5 5 15 5 20 0v-9M40 18v12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </article>
                        <article class="service-card">
                            <span class="service-number">04</span>
                            <div>
                                <h3>Electrical work</h3>
                                <p>Find a pro for everyday electrical jobs.</p>
                            </div>
                            <svg aria-hidden="true" viewBox="0 0 48 48" fill="none">
                                <path d="M27 7 13 26h10l-2 15 14-21H25l2-13Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            </svg>
                        </article>
                        <article class="service-card">
                            <span class="service-number">05</span>
                            <div>
                                <h3>Plumbing</h3>
                                <p>Get a hand with leaks, taps, and more.</p>
                            </div>
                            <svg aria-hidden="true" viewBox="0 0 48 48" fill="none">
                                <path d="M15 12v8a9 9 0 0 0 18 0v-2m-23 0h28m-7-7v7m-17 0v-7m8 20v8m-4-4h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </article>
                        <article class="service-card">
                            <span class="service-number">06</span>
                            <div>
                                <h3>Vehicle care</h3>
                                <p>Keep your everyday journeys moving.</p>
                            </div>
                            <svg aria-hidden="true" viewBox="0 0 48 48" fill="none">
                                <path d="m9 27 3-9h24l3 9v10h-5v-4H14v4H9V27Zm3 0h24M16 18l2-5h12l2 5m-17 14h2m16 0h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </article>
                    </div>
                    <p class="section-note">A starting point for the services your neighborhood needs.</p>
                </div>
            </section>

            <section class="steps-section" id="how-it-works">
                <div class="page-container steps-layout">
                    <div class="steps-intro">
                        <p class="eyebrow"><span aria-hidden="true"></span> Simple by design</p>
                        <h2>Finding good help<br><em>should feel easy.</em></h2>
                        <p>
                            A clearer path from “I need a hand” to finding someone who can help.
                            That’s the experience Kachei is being built around.
                        </p>
                        <a class="text-link" href="#for-providers">Are you a local professional? <span aria-hidden="true">↗</span></a>
                    </div>

                    <ol class="steps-list">
                        <li>
                            <span class="step-number">01</span>
                            <div>
                                <h3>Start with what you need</h3>
                                <p>Explore local services by category and find the kind of help that fits.</p>
                            </div>
                            <span class="step-mark" aria-hidden="true">+</span>
                        </li>
                        <li>
                            <span class="step-number">02</span>
                            <div>
                                <h3>Get to know your options</h3>
                                <p>Compare provider profiles, service details, and customer feedback.</p>
                            </div>
                            <span class="step-mark" aria-hidden="true">+</span>
                        </li>
                        <li>
                            <span class="step-number">03</span>
                            <div>
                                <h3>Arrange a booking</h3>
                                <p>Connect with a provider and keep the details of your booking together.</p>
                            </div>
                            <span class="step-mark" aria-hidden="true">+</span>
                        </li>
                    </ol>
                </div>
            </section>

            <section class="provider-section" id="for-providers">
                <div class="page-container provider-panel">
                    <div class="provider-copy">
                        <p class="eyebrow eyebrow-light"><span aria-hidden="true"></span> For local professionals</p>
                        <h2>Good work deserves<br><em>to be found.</em></h2>
                        <p>
                            Kachei is being built to help local professionals share what they do,
                            manage service requests, and grow a reputation through their work.
                        </p>
                        <a class="button button-light" href="#services">
                            See the services
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="none">
                                <path d="M4.5 10h11m-4.5-4.5L15.5 10 11 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                    <div class="provider-art" aria-hidden="true">
                        <div class="provider-art-ring"></div>
                        <div class="provider-art-core">
                            <span class="provider-art-k">k</span>
                        </div>
                        <span class="provider-art-label">Local skill.<br>Real connection.</span>
                        <span class="provider-art-dot provider-art-dot-one"></span>
                        <span class="provider-art-dot provider-art-dot-two"></span>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="page-container footer-inner">
                <a class="brand footer-brand" href="#top" aria-label="Kachei home">
                    <span class="brand-mark" aria-hidden="true">k</span>
                    <span>Kachei</span>
                </a>
                <p>Made for local communities in Bangladesh.</p>
                <span class="footer-copyright">&copy; {{ date('Y') }} Kachei</span>
            </div>
        </footer>
    </body>
</html>
