<?php

use App\Models\User;
use App\Support\DashboardDemoData;

function dashboardHtml($test, string $url): string
{
    return $test->get($url)->assertOk()->getContent();
}

it('renders the customer dashboard shell hooks exactly once', function () {
    $html = dashboardHtml($this, route('customer.dashboard', absolute: false));

    expect(substr_count($html, 'data-dashboard-panel='))->toBe(6)
        ->and(substr_count($html, 'data-nav-item="overview"'))->toBe(1)
        ->and(substr_count($html, 'data-mob-item="overview"'))->toBe(1)
        ->and(substr_count($html, 'id="account-menu-btn"'))->toBe(1)
        ->and(substr_count($html, 'id="account-menu-dropdown"'))->toBe(1)
        ->and(substr_count($html, 'id="page-greeting"'))->toBe(1)
        ->and(substr_count($html, 'id="section-subtitle"'))->toBe(1);
});

it('renders customer-only content in customer mode and hides vendor content', function () {
    $html = dashboardHtml($this, route('customer.dashboard', absolute: false));

    foreach (['Your home, handled', 'Book a service', 'Active bookings', 'Quick rebook', 'Unread messages', 'Account security'] as $text) {
        expect($html)->toContain($text);
    }

    foreach (['Vendor studio', 'Pending requests', 'Earnings snapshot', 'Payout details', 'Business documents'] as $text) {
        expect($html)->not->toContain($text);
    }
});

it('renders vendor-only content in vendor mode and links back to customer view', function () {
    $html = dashboardHtml($this, route('vendor.dashboard', absolute: false));

    foreach (['Vendor studio', 'Pending requests', 'Earnings snapshot', 'Payout details', 'Business documents', 'View profile'] as $text) {
        expect($html)->toContain($text);
    }

    expect($html)->toContain('href="'.route('customer.dashboard').'"')
        ->and($html)->toContain('Customer view')
        ->and($html)->not->toContain('Quick rebook')
        ->and($html)->not->toContain('Your home, handled')
        ->and($html)->not->toContain('Account security');
});

it('keeps guest greeting fallbacks and logout forms in both dashboards', function () {
    $customer = dashboardHtml($this, route('customer.dashboard', absolute: false));
    $vendor = dashboardHtml($this, route('vendor.dashboard', absolute: false));

    expect($customer)->toContain('Welcome back, Nusrat')
        ->and($vendor)->toContain('Welcome back, Rafiqul Islam');

    foreach ([$customer, $vendor] as $html) {
        expect($html)->toContain('action="'.route('logout').'"');
    }
});

it('only shows the vendor-studio switch when the customer mode is allowed', function () {
    $html = dashboardHtml($this, route('customer.dashboard', absolute: false));

    expect($html)->not->toContain('Vendor studio')
        ->and($html)->not->toContain('href="'.route('vendor.dashboard').'"');
});

it('builds the customer dashboard view model with guest fallbacks', function () {
    $data = DashboardDemoData::for('customer', null);

    expect($data['profile']['name'])->toBe('Nusrat')
        ->and($data['profile']['businessName'])->toBe('Nusrat')
        ->and($data['profile']['email'])->toBe('nusrat@example.com')
        ->and($data['profile']['phone'])->toBe('+880 1712-345678')
        ->and($data['badges'])->toBe(['bookings' => 2, 'messages' => 3])
        ->and($data['sections']['bookings']['rows'][0]['title'])->toBe('AC servicing & gas refill')
        ->and($data['sections']['bookings']['rows'][0]['meta'])->toBe('Rafiqul Islam · Today, 2:30 PM · House 42, Road 7, Dhanmondi')
        ->and($data['sections']['verification']['documents'])->toBe([])
        ->and($data['sections']['reviews']['count'])->toBe(12);
});

it('builds the vendor dashboard view model with guest fallbacks', function () {
    $data = DashboardDemoData::for('vendor', null);

    expect($data['profile']['name'])->toBe('Rafiqul Islam')
        ->and($data['profile']['businessName'])->toBe('Rafiqul Islam Services')
        ->and($data['profile']['email'])->toBe('rafiqul@example.com')
        ->and($data['profile']['phone'])->toBe('+880 1812-345678')
        ->and($data['badges'])->toBe(['bookings' => 3, 'messages' => 3])
        ->and($data['sections']['bookings']['rows'][0]['title'])->toBe('Farhana Rahman')
        ->and($data['sections']['bookings']['rows'][0]['meta'])->toBe('Electrical wiring check · Today, 11:00 AM · Dhanmondi')
        ->and($data['sections']['verification']['documents'])->toHaveCount(4)
        ->and($data['sections']['reviews']['count'])->toBe(48);
});

it('reads signed-in profile values and verification flags', function () {
    $user = User::factory()->create(['name' => 'Nusrat Jahan', 'email' => 'nusrat.j@example.com']);
    $user->email_verified_at = null;
    $user->save();

    $data = DashboardDemoData::for('customer', $user);

    expect($data['profile']['name'])->toBe('Nusrat Jahan')
        ->and($data['profile']['initials'])->toBe('NJ')
        ->and($data['profile']['email'])->toBe('nusrat.j@example.com')
        ->and($data['profile']['emailVerified'])->toBeFalse();
});

it('rejects unknown dashboard modes', function () {
    DashboardDemoData::for('admin', null);
})->throws(InvalidArgumentException::class);

it('renders dashboard copy with Laravel localization and no JS i18n hooks', function () {
    foreach (['customer', 'vendor'] as $mode) {
        $html = dashboardHtml($this, route($mode.'.dashboard', absolute: false));

        expect($html)->not->toContain('data-i18n')
            ->and($html)->not->toContain('dashboard.json');
    }
});
