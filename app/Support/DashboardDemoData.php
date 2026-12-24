<?php

namespace App\Support;

use App\Models\User;

/**
 * Demo view model for the customer and vendor dashboards.
 *
 * Mirrors the shape the dashboards will eventually read from real tables, so
 * the Blade components can switch to controller-provided data without markup
 * changes. The active mode is passed in explicitly — this class never reads the
 * user's signup intent or any other role signal.
 */
final class DashboardDemoData
{
    /**
     * Build the dashboard view model for one mode.
     *
     * @return array<string, mixed>
     */
    public static function for(string $mode, ?User $user): array
    {
        return match ($mode) {
            'customer' => self::customer(self::profile($mode, $user)),
            'vendor' => self::vendor(self::profile($mode, $user)),
            default => throw new \InvalidArgumentException("Unknown dashboard mode [{$mode}]."),
        };
    }

    /**
     * Account details shared by both dashboards.
     *
     * @return array<string, mixed>
     */
    private static function profile(string $mode, ?User $user): array
    {
        $isVendor = $mode === 'vendor';
        $name = $user?->name ?? ($isVendor ? 'Rafiqul Islam' : 'Nusrat');
        $nameParts = collect(preg_split('/\s+/', trim($name)) ?: [])->filter()->take(2);

        return [
            'name' => $name,
            'businessName' => $isVendor ? $name.' Services' : $name,
            'initials' => $nameParts->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'K',
            'email' => $user?->email ?? ($isVendor ? 'rafiqul@example.com' : 'nusrat@example.com'),
            'phone' => $user?->phone ?: ($isVendor ? '+880 1812-345678' : '+880 1712-345678'),
            'emailVerified' => $user !== null && $user->email_verified_at !== null,
            'phoneVerified' => $user !== null && $user->phone_verified_at !== null,
            'verificationSent' => session('status') === 'verification-link-sent',
        ];
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return array<string, mixed>
     */
    private static function customer(array $profile): array
    {
        return [
            'profile' => $profile,
            'badges' => ['bookings' => 2, 'messages' => 3],
            'sections' => [
                'overview' => [
                    'hero' => [
                        'service' => 'AC servicing & gas refill',
                        'provider' => 'Rafiqul Islam',
                        'rating' => '4.9',
                        'when' => 'Today, 2:30 PM',
                        'where' => 'House 42, Road 7, Dhanmondi',
                        'reference' => '#KC-2481',
                        'summaryService' => 'AC repair',
                        'duration' => '90 min',
                        'total' => '৳1,850',
                    ],
                    'stats' => [
                        ['icon' => 'calendar-check', 'iconClass' => 'bg-mint-50 text-primary', 'value' => '2', 'label' => 'Active bookings', 'note' => 'Next visit today at 2:30 PM'],
                        ['icon' => 'message-circle', 'iconClass' => 'bg-saffron-tint text-[#92400E]', 'value' => '3', 'label' => 'Unread messages', 'note' => 'From 2 professionals'],
                        ['icon' => 'repeat', 'iconClass' => 'bg-soft text-primary', 'value' => '5', 'label' => 'Saved pros', 'note' => 'Ready to book again'],
                        ['icon' => 'check-circle', 'iconClass' => 'bg-mint-50 text-primary', 'value' => '12', 'label' => 'Completed jobs', 'note' => '4.9 average rating given'],
                    ],
                    'activeBookings' => [
                        ['day' => '24', 'month' => 'Dec', 'title' => 'AC servicing & gas refill', 'meta' => 'Rafiqul Islam · Today, 2:30 PM · Dhanmondi', 'price' => '৳1,850', 'status' => 'Confirmed', 'chip' => 'border-mint-200 bg-mint-50 text-primary'],
                        ['day' => '27', 'month' => 'Dec', 'title' => 'Deep home cleaning', 'meta' => 'Sharmin Akter · Sunday, 10:00 AM · Mohammadpur', 'price' => '৳2,400', 'status' => 'Pending confirmation', 'chip' => 'border-saffron/30 bg-saffron-tint text-[#92400E]'],
                        ['day' => '02', 'month' => 'Jan', 'title' => 'Ceiling fan installation', 'meta' => 'Jahid Hasan · Friday, 4:00 PM · Dhanmondi', 'price' => '৳950', 'status' => 'Scheduled', 'chip' => 'border-border bg-soft text-body'],
                    ],
                    'quickRebook' => [
                        ['icon' => 'wind', 'service' => 'AC servicing', 'meta' => 'Rafiqul Islam · ৳1,850'],
                        ['icon' => 'sparkles', 'service' => 'Deep home cleaning', 'meta' => 'Sharmin Akter · ৳2,400'],
                        ['icon' => 'droplets', 'service' => 'Plumbing repair', 'meta' => 'Mizanur Rahman · ৳650'],
                    ],
                    'unreadMessages' => [
                        ['initials' => 'RI', 'name' => 'Rafiqul Islam', 'time' => '2m ago', 'snippet' => 'I have the R32 gas cylinder ready for today’s visit.'],
                        ['initials' => 'SA', 'name' => 'Sharmin Akter', 'time' => '1h ago', 'snippet' => 'Our team will arrive around 10:00 AM on Sunday.'],
                        ['initials' => 'JH', 'name' => 'Jahid Hasan', 'time' => 'Yesterday', 'snippet' => 'Could you share a photo of the fan model before Friday?'],
                    ],
                ],
                'bookings' => [
                    'rows' => [
                        ['day' => '24', 'month' => 'Dec', 'title' => 'AC servicing & gas refill', 'meta' => 'Rafiqul Islam · Today, 2:30 PM · House 42, Road 7, Dhanmondi', 'price' => '৳1,850', 'status' => 'Confirmed', 'chip' => 'border-mint-200 bg-mint-50 text-primary'],
                        ['day' => '27', 'month' => 'Dec', 'title' => 'Deep home cleaning', 'meta' => 'Sharmin Akter · Sunday, 10:00 AM · Flat 5B, Mohammadpur', 'price' => '৳2,400', 'status' => 'Pending confirmation', 'chip' => 'border-saffron/30 bg-saffron-tint text-[#92400E]'],
                        ['day' => '02', 'month' => 'Jan', 'title' => 'Ceiling fan installation', 'meta' => 'Jahid Hasan · Friday, 4:00 PM · Dhanmondi', 'price' => '৳950', 'status' => 'Scheduled', 'chip' => 'border-border bg-soft text-body'],
                        ['day' => '18', 'month' => 'Nov', 'title' => 'Bathroom tap replacement', 'meta' => 'Mizanur Rahman · Completed · Lalmatia', 'price' => '৳650', 'status' => 'Completed', 'chip' => 'border-border bg-soft text-body'],
                    ],
                ],
                'messages' => [
                    'threads' => [
                        ['initials' => 'RI', 'name' => 'Rafiqul Islam', 'service' => 'AC servicing & gas refill', 'time' => '2m ago', 'snippet' => 'I have the R32 gas cylinder ready for today’s visit.', 'unread' => 2, 'active' => true],
                        ['initials' => 'SA', 'name' => 'Sharmin Akter', 'service' => 'Deep home cleaning', 'time' => '1h ago', 'snippet' => 'Our team will arrive around 10:00 AM on Sunday.', 'unread' => 1, 'active' => false],
                        ['initials' => 'JH', 'name' => 'Jahid Hasan', 'service' => 'Ceiling fan installation', 'time' => 'Yesterday', 'snippet' => 'Could you share a photo of the fan model before Friday?', 'unread' => 0, 'active' => false],
                    ],
                    'active' => [
                        'initials' => 'RI',
                        'name' => 'Rafiqul Islam',
                        'subtitle' => 'AC servicing & gas refill',
                        'badgeIcon' => 'shield-check',
                        'badgeLabel' => 'Verified pro',
                        'messages' => [
                            ['align' => 'start', 'text' => 'Assalamu alaikum, I have the gas cylinder ready for today.'],
                            ['align' => 'end', 'text' => 'Perfect, see you at 2:30.'],
                            ['align' => 'start', 'text' => 'I am about 10 minutes away.'],
                        ],
                    ],
                ],
                'reviews' => [
                    'average' => '4.9',
                    'count' => 12,
                    'countLabel' => 'Based on 12 completed jobs',
                    'distribution' => [
                        ['stars' => 5, 'count' => 10, 'width' => '84%'],
                        ['stars' => 4, 'count' => 2, 'width' => '16%'],
                        ['stars' => 3, 'count' => 0, 'width' => '0%'],
                        ['stars' => 2, 'count' => 0, 'width' => '0%'],
                        ['stars' => 1, 'count' => 0, 'width' => '0%'],
                    ],
                    'items' => [
                        ['initials' => 'RI', 'name' => 'Rafiqul Islam', 'service' => 'AC servicing & gas refill', 'date' => '2 days ago', 'rating' => 5, 'quote' => 'Found the cooling issue quickly, explained the cost upfront and left the room spotless.'],
                        ['initials' => 'SA', 'name' => 'Sharmin Akter', 'service' => 'Deep home cleaning', 'date' => '12 Dec 2026', 'rating' => 5, 'quote' => 'Very thorough with the kitchen and bathrooms. On time and easy to communicate with.'],
                        ['initials' => 'MR', 'name' => 'Mizanur Rahman', 'service' => 'Bathroom tap replacement', 'date' => '19 Nov 2026', 'rating' => 4, 'quote' => 'Quick, tidy work and a fair price. Would book again for small plumbing fixes.'],
                    ],
                ],
                'account' => [
                    'area' => 'Dhanmondi, Dhaka',
                    'notifications' => [
                        ['title' => 'Booking updates', 'body' => 'Confirmations, arrival reminders and schedule changes.', 'checked' => true],
                        ['title' => 'Messages from pros', 'body' => 'New replies tied to your active bookings.', 'checked' => true],
                        ['title' => 'Offers and seasonal tips', 'body' => 'Occasional savings on popular home services.', 'checked' => false],
                    ],
                    'securityNote' => 'Password last changed 3 months ago',
                ],
                'verification' => [
                    'documents' => [],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return array<string, mixed>
     */
    private static function vendor(array $profile): array
    {
        return [
            'profile' => $profile,
            'badges' => ['bookings' => 3, 'messages' => 3],
            'sections' => [
                'overview' => [
                    'hero' => [
                        'date' => '24 Dec',
                        'nextService' => 'Electrical wiring check',
                        'nextName' => 'Farhana Rahman',
                        'nextTime' => '11:00 AM',
                        'appointments' => [
                            ['time' => '11:00 AM', 'name' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'status' => 'Confirmed', 'pending' => false],
                            ['time' => '2:30 PM', 'name' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'status' => 'Confirmed', 'pending' => false],
                            ['time' => '5:30 PM', 'name' => 'Sadia Islam', 'service' => 'Lighting installation', 'status' => 'Pending confirmation', 'pending' => true],
                        ],
                    ],
                    'stats' => [
                        ['icon' => 'calendar-check', 'iconClass' => 'bg-mint-50 text-primary', 'value' => '3', 'label' => 'Today’s appointments', 'note' => 'Next one starts at 11:00 AM'],
                        ['icon' => 'bell', 'iconClass' => 'bg-saffron-tint text-[#92400E]', 'value' => '2', 'label' => 'Pending requests', 'note' => '1 expires in 4 hours'],
                        ['icon' => 'wallet', 'iconClass' => 'bg-soft text-primary', 'value' => '৳18,500', 'label' => 'This week’s earnings', 'note' => '৳5,500 pending payout'],
                        ['icon' => 'eye', 'iconClass' => 'bg-mint-50 text-primary', 'value' => '128', 'label' => 'Profile views', 'note' => '+12% vs last week'],
                    ],
                    'pendingRequests' => [
                        ['initials' => 'NJ', 'name' => 'Nusrat Jahan', 'service' => 'AC servicing & gas refill', 'meta' => 'Today · 2:30 PM · Dhanmondi', 'price' => '৳1,850', 'expires' => 'Expires in 4h'],
                        ['initials' => 'IH', 'name' => 'Imran Hossain', 'service' => 'Bathroom pipe leak repair', 'meta' => 'Tomorrow · 10:00 AM · Mohammadpur', 'price' => '৳1,200', 'expires' => 'Expires in 21h'],
                    ],
                    'earningsBars' => [
                        ['label' => 'Mon', 'height' => 42],
                        ['label' => 'Tue', 'height' => 58],
                        ['label' => 'Wed', 'height' => 36],
                        ['label' => 'Thu', 'height' => 64],
                        ['label' => 'Fri', 'height' => 80],
                        ['label' => 'Sat', 'height' => 96, 'highlight' => true],
                        ['label' => 'Sun', 'height' => 54],
                    ],
                    'ratingBars' => [
                        ['label' => 'Jun', 'height' => 56],
                        ['label' => 'Jul', 'height' => 64],
                        ['label' => 'Aug', 'height' => 68],
                        ['label' => 'Sep', 'height' => 82],
                        ['label' => 'Oct', 'height' => 100, 'highlight' => true],
                    ],
                ],
                'bookings' => [
                    'rows' => [
                        ['day' => '24', 'month' => 'Dec', 'title' => 'Farhana Rahman', 'meta' => 'Electrical wiring check · Today, 11:00 AM · Dhanmondi', 'price' => '৳2,200', 'status' => 'Confirmed', 'chip' => 'border-mint-200 bg-mint-50 text-primary'],
                        ['day' => '24', 'month' => 'Dec', 'title' => 'Tanvir Ahmed', 'meta' => 'Fan & switch repair · Today, 2:30 PM · Mohammadpur', 'price' => '৳1,100', 'status' => 'Confirmed', 'chip' => 'border-mint-200 bg-mint-50 text-primary'],
                        ['day' => '24', 'month' => 'Dec', 'title' => 'Sadia Islam', 'meta' => 'Lighting installation · Today, 5:30 PM · Lalmatia', 'price' => '৳1,600', 'status' => 'Pending confirmation', 'chip' => 'border-saffron/30 bg-saffron-tint text-[#92400E]'],
                        ['day' => '27', 'month' => 'Dec', 'title' => 'Nusrat Jahan', 'meta' => 'AC servicing & gas refill · Sunday, 10:00 AM · Dhanmondi', 'price' => '৳1,850', 'status' => 'Scheduled', 'chip' => 'border-border bg-soft text-body'],
                    ],
                ],
                'messages' => [
                    'threads' => [
                        ['initials' => 'FR', 'name' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'time' => '5m ago', 'snippet' => 'I am home now, please ring the bell when you arrive.', 'unread' => 2, 'active' => true],
                        ['initials' => 'TA', 'name' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'time' => '1h ago', 'snippet' => 'The master bedroom fan also rattles, can you check it?', 'unread' => 1, 'active' => false],
                        ['initials' => 'SI', 'name' => 'Sadia Islam', 'service' => 'Lighting installation', 'time' => 'Yesterday', 'snippet' => 'Do you need me to buy the dimmer switches?', 'unread' => 0, 'active' => false],
                    ],
                    'active' => [
                        'initials' => 'FR',
                        'name' => 'Farhana Rahman',
                        'subtitle' => 'Electrical wiring check · Today, 11:00 AM',
                        'badgeIcon' => 'calendar-check',
                        'badgeLabel' => 'Confirmed',
                        'messages' => [
                            ['align' => 'start', 'text' => 'I am home now, please ring the bell when you arrive.'],
                            ['align' => 'end', 'text' => 'On my way, I will be there in 10 minutes.'],
                            ['align' => 'start', 'text' => 'Great, thank you!'],
                        ],
                    ],
                ],
                'reviews' => [
                    'average' => '4.9',
                    'count' => 48,
                    'countLabel' => 'Based on 48 reviews',
                    'distribution' => [
                        ['stars' => 5, 'count' => 39, 'width' => '81%'],
                        ['stars' => 4, 'count' => 7, 'width' => '15%'],
                        ['stars' => 3, 'count' => 2, 'width' => '4%'],
                        ['stars' => 2, 'count' => 0, 'width' => '0%'],
                        ['stars' => 1, 'count' => 0, 'width' => '0%'],
                    ],
                    'items' => [
                        ['initials' => 'FR', 'name' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'date' => '2 days ago', 'rating' => 5, 'quote' => 'Arrived on time and explained the wiring issue clearly. Clean work and no surprises on price.'],
                        ['initials' => 'TA', 'name' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'date' => '8 Dec 2026', 'rating' => 5, 'quote' => 'Fixed two fans and a switch panel in one visit. Friendly, quick and fair.'],
                        ['initials' => 'NJ', 'name' => 'Nusrat Jahan', 'service' => 'AC servicing & gas refill', 'date' => '28 Nov 2026', 'rating' => 4, 'quote' => 'Very good service, just arrived a little later than planned. Would book again.'],
                    ],
                ],
                'account' => [
                    'area' => 'Dhanmondi, Dhaka',
                    'category' => 'Electrical & home repair',
                    'serviceArea' => 'Dhanmondi, Mohammadpur & Lalmatia',
                    'payoutMethod' => 'bKash · ৳•••• 4821',
                    'nextPayout' => 'Sunday, 28 Dec',
                ],
                'verification' => [
                    'documents' => [
                        ['label' => 'National ID (NID)', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
                        ['label' => 'Trade licence', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
                        ['label' => 'Certification', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
                        ['label' => 'Other supporting document', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
                    ],
                ],
            ],
        ];
    }
}
