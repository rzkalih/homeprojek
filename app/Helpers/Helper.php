<?php
if (!function_exists('statusColor')) {
    function statusColor($status)
    {
        return match ($status) {
            'Coming Soon' => 'bg-yellow-500 text-white',
            'Sedang Berjalan' => 'bg-green-500 text-white',
            'Sudah Selesai' => 'bg-gray-500 text-white',
            default => 'bg-blue-500 text-white',
        };
    }
}
