<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        $val = (float) ($amount ?? 0);

        return 'Rp ' . number_format($val, 0, ',', '.');
    }
}

if (! function_exists('format_date_id')) {
    function format_date_id(?string $date, bool $withDay = false): string
    {
        if (empty($date)) {
            return '-';
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return $date;
        }

        $days = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];

        $months = [
            1  => 'Jan', 2  => 'Feb', 3  => 'Mar', 4  => 'Apr',
            5  => 'Mei', 6  => 'Jun', 7  => 'Jul', 8  => 'Agu',
            9  => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $d = (int) date('j', $timestamp);
        $m = $months[(int) date('n', $timestamp)] ?? '';
        $y = date('Y', $timestamp);

        if ($withDay) {
            $dayName = $days[date('l', $timestamp)] ?? '';

            return "{$dayName}, {$d} {$m} {$y}";
        }

        return "{$d} {$m} {$y}";
    }
}

if (! function_exists('format_datetime_id')) {
    function format_datetime_id(?string $datetime): string
    {
        if (empty($datetime)) {
            return '-';
        }

        $timestamp = strtotime($datetime);
        if ($timestamp === false) {
            return $datetime;
        }

        return format_date_id($datetime) . ', ' . date('H:i', $timestamp) . ' WIB';
    }
}

if (! function_exists('format_time_wib')) {
    function format_time_wib(?string $time): string
    {
        if (empty($time)) {
            return '-';
        }

        return substr($time, 0, 5) . ' WIB';
    }
}

if (! function_exists('status_badge_class')) {
    function status_badge_class(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'paid', 'published', 'active', 'valid', 'success' => 'badge-soft-success',
            'pending', 'draft'                                => 'badge-soft-warning',
            'used', 'refunded'                                => 'badge-soft-info',
            'expired', 'cancelled', 'failed', 'inactive', 'archived', 'rejected_used', 'rejected_invalid', 'rejected_unpaid', 'rejected_wrong_event' => 'badge-soft-danger',
            default => 'badge-soft-secondary',
        };
    }
}

if (! function_exists('status_label_id')) {
    function status_label_id(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'pending'              => 'Menunggu Bayar',
            'paid'                 => 'Lunas',
            'expired'              => 'Kedaluwarsa',
            'cancelled'            => 'Dibatalkan',
            'failed'               => 'Gagal',
            'refunded'             => 'Refund',
            'valid'                => 'Valid',
            'used'                 => 'Sudah Digunakan',
            'published'            => 'Dipublikasikan',
            'draft'                => 'Draft',
            'archived'             => 'Diarsipkan',
            'active'               => 'Aktif',
            'inactive'             => 'Nonaktif',
            'success'              => 'Berhasil Check-in',
            'rejected_used'        => 'Ditolak (Sudah Dipakai)',
            'rejected_invalid'     => 'Ditolak (Tidak Valid)',
            'rejected_unpaid'      => 'Ditolak (Belum Lunas)',
            'rejected_wrong_event' => 'Ditolak (Salah Acara)',
            default                => ucfirst((string) $status),
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        return match (strtolower((string) $method)) {
            'virtual_account' => 'Virtual Account',
            'qris'            => 'QRIS Instan',
            'e_wallet'        => 'E-Wallet',
            'bank_transfer'   => 'Transfer Bank',
            'manual_transfer' => 'Konfirmasi Manual',
            default           => ucwords(str_replace('_', ' ', (string) $method)),
        };
    }
}

if (! function_exists('poster_url')) {
    function poster_url(?string $poster): string
    {
        if (empty($poster)) {
            return base_url('uploads/posters/default-poster.svg');
        }
        if (str_starts_with($poster, 'http://') || str_starts_with($poster, 'https://')) {
            return $poster;
        }

        return base_url('uploads/posters/' . ltrim($poster, '/'));
    }
}

if (! function_exists('role_dashboard_url')) {
    function role_dashboard_url(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'admin'     => site_url('admin/dashboard'),
            'organizer' => site_url('organizer/dashboard'),
            'officer'   => site_url('officer/dashboard'),
            default     => site_url('customer/dashboard'),
        };
    }
}

if (! function_exists('slugify_text')) {
    function slugify_text(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';

        return trim($slug, '-') ?: 'item-' . time();
    }
}
