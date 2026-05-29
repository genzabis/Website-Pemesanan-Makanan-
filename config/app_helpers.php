<?php
require_once __DIR__ . '/config.php';

function getStatusBadgeClass(string $status): string {
    $normalized = strtolower(trim($status));

    return match ($normalized) {
        'selesai', 'completed' => 'success',
        'diproses', 'processing' => 'warning',
        'dikirim', 'shipped' => 'primary',
        'dibatalkan', 'cancelled' => 'danger',
        'pending', 'menunggu' => 'secondary',
        default => 'secondary',
    };
}

function getStatusLabel(string $status): string {
    $normalized = strtolower(trim($status));

    return match ($normalized) {
        'completed' => 'Selesai',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'cancelled' => 'Dibatalkan',
        'pending' => 'Pending',
        default => ucfirst($status),
    };
}

function formatRupiah(float|int $amount): string {
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}
