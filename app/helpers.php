<?php

// ============================================
// GLOBAL HELPER FUNCTIONS
// ============================================

if (!function_exists('formatMoney')) {
    function formatMoney($amount, $symbol = true)
    {
        if (!$amount && $amount !== 0) return $symbol ? "KSh 0.00" : "0.00";
        $formatted = number_format($amount, 2);
        return $symbol ? "KSh {$formatted}" : $formatted;
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'M d, Y')
    {
        if (!$date) return 'N/A';
        try {
            return \Carbon\Carbon::parse($date)->format($format);
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($date)
    {
        if (!$date) return 'N/A';
        try {
            return \Carbon\Carbon::parse($date)->format('M d, Y H:i:s');
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }
}

if (!function_exists('getUserFullName')) {
    function getUserFullName($user)
    {
        if (!$user) return 'N/A';
        return "{$user->first_name} {$user->last_name}";
    }
}

if (!function_exists('getUserInitials')) {
    function getUserInitials($user)
    {
        if (!$user) return '?';
        return strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
    }
}

if (!function_exists('getOrderStatusBadge')) {
    function getOrderStatusBadge($status)
    {
        $badges = [
            'pending' => 'bg-yellow-500',
            'approved' => 'bg-blue-500',
            'processing' => 'bg-purple-500',
            'ready_for_pickup' => 'bg-green-500',
            'delivered' => 'bg-gray-500',
            'cancelled' => 'bg-red-500',
        ];
        return $badges[$status] ?? 'bg-gray-500';
    }
}

if (!function_exists('getPaymentStatusBadge')) {
    function getPaymentStatusBadge($status)
    {
        $badges = [
            'unpaid' => 'bg-red-500',
            'partially_paid' => 'bg-yellow-500',
            'fully_paid' => 'bg-green-500',
        ];
        return $badges[$status] ?? 'bg-gray-500';
    }
}

if (!function_exists('calculatePercentage')) {
    function calculatePercentage($part, $total)
    {
        if ($total == 0) return 0;
        return round(($part / $total) * 100, 2);
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($datetime)
    {
        if (!$datetime) return 'N/A';
        try {
            return \Carbon\Carbon::parse($datetime)->diffForHumans();
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }
}
