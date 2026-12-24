<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Demo data for the Admin verification queue.
 *
 * Mirrors the shape of the planned `vendor_profiles` + `vendor_documents`
 * tables (Phase 2, plan 04) so the screens can be swapped onto real Eloquent
 * models without changing the views. Every record is fictitious and nothing
 * here persists: decisions taken on the review screen are demonstration only.
 */
class AdminVerificationDemo
{
    /**
     * Every submission waiting for a decision, newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function vendors(): array
    {
        return [
            self::vendor(
                id: 'VP-1042',
                name: 'Mehedi Electric',
                owner: 'Mehedi Rahman',
                category: 'Electrician',
                area: 'Mohammadpur, Dhaka',
                submitted: '2026-12-24 08:40',
                priority: 'high',
                memberSince: '2026-12-19',
                phone: '01711 884 220',
                email: 'mehedi.electric@example.com',
                services: ['Electrical wiring', 'Fan & switch repair', 'Circuit breaker install'],
                coverage: ['Mohammadpur', 'Adabor', 'Shyamoli'],
                bio: 'Sole electrician covering west Dhaka. Twelve years on residential wiring, now taking bookings through Kachei.',
                checks: [
                    'Name on NID matches the account name',
                    'Trade licence is current and lists electrical work',
                    'Utility bill address matches the service area',
                ],
                flags: [],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 412_000, '2026-12-24 08:36', 'pending', 'Front side, all four corners visible.'),
                    self::document('licence', 'Trade licence', 'trade-licence.svg', 'image/svg+xml', 268_000, '2026-12-24 08:37', 'pending', 'Dhaka South City Corporation, valid to Feb 2027.'),
                    self::document('bill', 'Utility bill', 'utility-bill.svg', 'image/svg+xml', 191_000, '2026-12-24 08:38', 'pending', 'Address proof, issued 2 Dec 2026.'),
                ],
                history: [
                    ['at' => '2026-12-20 11:04', 'actor' => 'Mehedi Rahman', 'event' => 'Submitted three documents'],
                    ['at' => '2026-12-21 09:12', 'actor' => 'Rumana Karim', 'event' => 'Opened the submission, no decision'],
                ],
            ),
            self::vendor(
                id: 'VP-1041',
                name: 'Farhana Rahman',
                owner: 'Farhana Rahman',
                category: 'Customer',
                area: 'Dhanmondi, Dhaka',
                submitted: '2026-12-24 10:15',
                priority: 'normal',
                memberSince: '2026-12-22',
                phone: '01822 551 907',
                email: 'farhana.r@example.com',
                services: [],
                coverage: ['Dhanmondi'],
                bio: 'Customer account. Identity check requested after a booking dispute raised a name mismatch.',
                checks: [
                    'Name on NID matches the account name',
                    'No trade documents required for a customer account',
                ],
                flags: ['Customer account — identity check only'],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 388_000, '2026-12-24 10:11', 'pending', 'Front side only. Back side not uploaded.'),
                ],
                history: [
                    ['at' => '2026-12-24 10:15', 'actor' => 'Farhana Rahman', 'event' => 'Submitted identity document'],
                ],
            ),
            self::vendor(
                id: 'VP-1040',
                name: 'Sharmin Cleaning',
                owner: 'Sharmin Akter',
                category: 'Cleaning',
                area: 'Lalmatia, Dhaka',
                submitted: '2026-12-23 18:20',
                priority: 'high',
                memberSince: '2026-12-23',
                phone: '01933 402 118',
                email: 'sharmin.cleaning@example.com',
                services: ['Deep home cleaning', 'Office cleaning', 'Post-construction clean'],
                coverage: ['Lalmatia', 'Dhanmondi', 'Mohammadpur'],
                bio: 'Two-person cleaning team. Documents submitted on the same day the profile went live.',
                checks: [
                    'Name on NID matches the account name',
                    'Address on the bill is outside the stated service area',
                ],
                flags: ['Address proof sits two neighbourhoods outside the stated service area'],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 401_000, '2026-12-23 18:12', 'pending', 'Front side, slight glare across the ID number.'),
                    self::document('bill', 'Utility bill', 'utility-bill.svg', 'image/svg+xml', 205_000, '2026-12-23 18:18', 'pending', 'Address reads Mirpur, not Lalmatia.'),
                ],
                history: [
                    ['at' => '2026-12-23 18:20', 'actor' => 'Sharmin Akter', 'event' => 'Submitted two documents'],
                ],
            ),
            self::vendor(
                id: 'VP-1039',
                name: 'Jahid Hasan',
                owner: 'Jahid Hasan',
                category: 'Handyman',
                area: 'Mirpur, Dhaka',
                submitted: '2026-12-23 14:05',
                priority: 'normal',
                memberSince: '2026-12-14',
                phone: '01677 209 553',
                email: 'jahid.h@example.com',
                services: ['Furniture assembly', 'Minor repairs', 'Mounting'],
                coverage: ['Mirpur', 'Kazipara'],
                bio: 'Resubmission after the first NID photo was rejected for being cropped.',
                checks: [
                    'Name on NID matches the account name',
                    'Re-upload — the first photo cropped the ID number',
                ],
                flags: [],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 357_000, '2026-12-23 13:58', 'pending', 'Second attempt. Full card visible this time.'),
                ],
                history: [
                    ['at' => '2026-12-18 16:40', 'actor' => 'Jahid Hasan', 'event' => 'Submitted identity document'],
                    ['at' => '2026-12-19 10:02', 'actor' => 'Tahmid Islam', 'event' => 'Rejected — photo cropped the ID number', 'tone' => 'rejected'],
                    ['at' => '2026-12-23 14:05', 'actor' => 'Jahid Hasan', 'event' => 'Resubmitted a full-card photo'],
                ],
            ),
            self::vendor(
                id: 'VP-1038',
                name: 'Rafiqul Islam',
                owner: 'Rafiqul Islam',
                category: 'AC technician',
                area: 'Gulshan, Dhaka',
                submitted: '2026-12-22 16:32',
                priority: 'urgent',
                memberSince: '2026-12-02',
                phone: '01555 771 690',
                email: 'rafiqul.ac@example.com',
                services: ['AC servicing', 'Gas refill', 'Compressor replacement'],
                coverage: ['Gulshan', 'Banani', 'Baridhara'],
                bio: 'High volume vendor. Two open disputes are waiting on this verification to be resolved.',
                checks: [
                    'Name on NID matches the account name',
                    'Two open disputes on this vendor',
                    'Has taken twelve bookings while unverified',
                ],
                flags: ['Two open disputes', 'Accepted bookings before verification completed'],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 420_000, '2026-12-22 16:20', 'pending', 'Front side, laminated card.'),
                    self::document('licence', 'Trade licence', 'trade-licence.svg', 'image/svg+xml', 274_000, '2026-12-22 16:26', 'pending', 'Expires Jan 2027 — one month out.'),
                ],
                history: [
                    ['at' => '2026-12-22 16:32', 'actor' => 'Rafiqul Islam', 'event' => 'Submitted two documents'],
                    ['at' => '2026-12-23 09:15', 'actor' => 'System', 'event' => 'Flagged: 5 days in queue', 'tone' => 'rejected'],
                ],
            ),
            self::vendor(
                id: 'VP-1037',
                name: 'Tanvir Ahmed',
                owner: 'Tanvir Ahmed',
                category: 'Customer',
                area: 'Uttara, Dhaka',
                submitted: '2026-12-22 09:48',
                priority: 'normal',
                memberSince: '2026-11-30',
                phone: '01744 118 230',
                email: 'tanvir.a@example.com',
                services: [],
                coverage: ['Uttara'],
                bio: 'Identity check after a chargeback was filed against a completed booking.',
                checks: [
                    'Name on NID matches the account name',
                    'Chargeback on record',
                ],
                flags: ['Linked to a chargeback'],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 396_000, '2026-12-22 09:41', 'pending', 'Front side.'),
                    self::document('bill', 'Utility bill', 'utility-bill.svg', 'image/svg+xml', 188_000, '2026-12-22 09:45', 'pending', 'Address proof for Uttara.'),
                ],
                history: [
                    ['at' => '2026-12-22 09:48', 'actor' => 'Tanvir Ahmed', 'event' => 'Submitted two documents'],
                ],
            ),
            self::vendor(
                id: 'VP-1036',
                name: 'Nusrat Jahan',
                owner: 'Nusrat Jahan',
                category: 'Customer',
                area: 'Bashundhara, Dhaka',
                submitted: '2026-12-21 11:20',
                priority: 'low',
                memberSince: '2026-12-21',
                phone: '01399 220 447',
                email: 'nusrat.j@example.com',
                services: [],
                coverage: ['Bashundhara'],
                bio: 'New customer account asking for the verified badge before booking.',
                checks: [
                    'Name on NID matches the account name',
                ],
                flags: [],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 344_000, '2026-12-21 11:16', 'pending', 'Front side, soft focus.'),
                ],
                history: [
                    ['at' => '2026-12-21 11:20', 'actor' => 'Nusrat Jahan', 'event' => 'Submitted identity document'],
                ],
            ),
            self::vendor(
                id: 'VP-1035',
                name: 'Sadia Islam',
                owner: 'Sadia Islam',
                category: 'Tutor',
                area: 'Banani, Dhaka',
                submitted: '2026-12-20 20:05',
                priority: 'normal',
                memberSince: '2026-12-18',
                phone: '01866 903 512',
                email: 'sadia.tutor@example.com',
                services: ['HSC mathematics', 'Physics', 'Admission coaching'],
                coverage: ['Banani', 'Gulshan'],
                bio: 'Tutor listing an academic certificate alongside her NID.',
                checks: [
                    'Name on NID matches the account name',
                    'Certificate holder name matches the account name',
                ],
                flags: [],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 370_000, '2026-12-20 19:58', 'pending', 'Front side.'),
                    self::document('licence', 'Academic certificate', 'trade-licence.svg', 'image/svg+xml', 255_000, '2026-12-20 20:02', 'pending', 'BSc certificate, name matches.'),
                ],
                history: [
                    ['at' => '2026-12-20 20:05', 'actor' => 'Sadia Islam', 'event' => 'Submitted two documents'],
                ],
            ),
            self::vendor(
                id: 'VP-1034',
                name: 'Abul Kalam',
                owner: 'Abul Kalam',
                category: 'Plumber',
                area: 'Old Dhaka, Dhaka',
                submitted: '2026-12-19 13:10',
                priority: 'normal',
                memberSince: '2026-12-19',
                phone: '01911 665 084',
                email: 'abul.plumb@example.com',
                services: ['Leak repair', 'Pipe replacement', 'Water tank fitting'],
                coverage: ['Old Dhaka', 'Kotwali'],
                bio: 'Has not opened Kachei since submitting. Two documents are below the readable size.',
                checks: [
                    'Name on NID matches the account name',
                    'Both uploads are smaller than the 300 KB quality floor',
                ],
                flags: ['Uploaded files are low resolution', 'No activity since submission'],
                documents: [
                    self::document('nid', 'National ID', 'national-id-front.svg', 'image/svg+xml', 96_000, '2026-12-19 13:02', 'pending', 'Very small file, ID number is not legible.'),
                    self::document('licence', 'Trade licence', 'trade-licence.svg', 'image/svg+xml', 88_000, '2026-12-19 13:06', 'pending', 'Blurred, expiry date unreadable.'),
                ],
                history: [
                    ['at' => '2026-12-19 13:10', 'actor' => 'Abul Kalam', 'event' => 'Submitted two documents'],
                ],
            ),
        ];
    }

    /**
     * One submission, or null when the id is unknown.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $id): ?array
    {
        foreach (self::vendors() as $vendor) {
            if ($vendor['id'] === $id) {
                return $vendor;
            }
        }

        return null;
    }

    /**
     * Queue counters used by the page header and the filter chips.
     *
     * @return array{total: int, oldest: string|null, overdue: int, documents: int, urgent: int}
     */
    public static function stats(): array
    {
        $vendors = self::vendors();

        return [
            'total' => count($vendors),
            'oldest' => $vendors === [] ? null : min(array_column($vendors, 'submitted')),
            'overdue' => count(array_filter($vendors, fn (array $vendor): bool => $vendor['age_hours'] >= 48)),
            'documents' => array_sum(array_map(fn (array $vendor): int => count($vendor['documents']), $vendors)),
            'urgent' => count(array_filter($vendors, fn (array $vendor): bool => $vendor['priority'] === 'urgent')),
        ];
    }

    public static function hoursSince(string $timestamp): int
    {
        return max(0, (int) ceil(Carbon::parse($timestamp)->diffInMinutes(now(), true) / 60));
    }

    public static function ageLabel(int $hours): string
    {
        return match (true) {
            $hours < 1 => 'Under an hour',
            $hours < 24 => $hours.' '.str('hour')->plural($hours > 1).' in queue',
            default => (int) floor($hours / 24).' '.str('day')->plural((int) floor($hours / 24) > 1).' in queue',
        };
    }

    public static function submittedLabel(string $timestamp): string
    {
        $submitted = Carbon::parse($timestamp);

        return match (true) {
            $submitted->isToday() => 'Today, '.$submitted->format('g:i A'),
            $submitted->isYesterday() => 'Yesterday, '.$submitted->format('g:i A'),
            default => $submitted->format('j M Y, g:i A'),
        };
    }

    public static function humanSize(int $bytes): string
    {
        return $bytes >= 1_048_576
            ? number_format($bytes / 1_048_576, 1).' MB'
            : number_format($bytes / 1024).' KB';
    }

    /**
     * @return array<string, mixed>
     */
    private static function vendor(
        string $id,
        string $name,
        string $owner,
        string $category,
        string $area,
        string $submitted,
        string $priority,
        string $memberSince,
        string $phone,
        string $email,
        array $services,
        array $coverage,
        string $bio,
        array $checks,
        array $flags,
        array $documents,
        array $history,
    ): array {
        $isCustomer = $category === 'Customer';
        $ageHours = self::hoursSince($submitted);

        return [
            'id' => $id,
            'name' => $name,
            'initials' => self::initials($name),
            'owner' => $owner,
            'role' => $isCustomer ? 'Customer' : 'Vendor',
            'category' => $category,
            'area' => $area,
            'submitted' => $submitted,
            'submitted_label' => self::submittedLabel($submitted),
            'age_hours' => $ageHours,
            'age_label' => self::ageLabel($ageHours),
            'overdue' => $ageHours >= 48,
            'priority' => $priority,
            'member_since' => Carbon::parse($memberSince)->format('j M Y'),
            'phone' => $phone,
            'phone_masked' => self::maskPhone($phone),
            'email' => $email,
            'email_masked' => self::maskEmail($email),
            'services' => $services,
            'coverage' => $coverage,
            'bio' => $bio,
            'checks' => $checks,
            'flags' => $flags,
            'documents' => $documents,
            'document_count' => count($documents),
            'document_total' => self::humanSize((int) array_sum(array_column($documents, 'size_bytes'))),
            'document_labels' => implode(' · ', array_column($documents, 'label')),
            'history' => $history,
            'status' => 'pending',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function document(
        string $key,
        string $label,
        string $file,
        string $mime,
        int $size,
        string $uploaded,
        string $status,
        string $note,
    ): array {
        return [
            'key' => $key,
            'label' => $label,
            'file' => $file,
            'url' => asset('assets/admin/demo/'.$file),
            'mime' => $mime,
            'size_bytes' => $size,
            'size_label' => self::humanSize($size),
            'uploaded' => $uploaded,
            'uploaded_label' => self::submittedLabel($uploaded),
            'status' => $status,
            'note' => $note,
        ];
    }

    private static function initials(string $name): string
    {
        return collect(preg_split('/\s+/', trim($name)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    private static function maskPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        return strlen($digits) < 6
            ? $phone
            : substr($digits, 0, 4).' ••• '.substr($digits, -3);
    }

    private static function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return mb_substr($local, 0, 2).'•••@'.$domain;
    }
}
