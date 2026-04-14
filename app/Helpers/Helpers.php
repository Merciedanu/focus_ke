<?php

namespace App\Helpers;

use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class Helpers
{
    /**
     * Format currency in Kenyan Shillings
     */
    public static function formatMoney($amount, $symbol = true)
    {
        if (!$amount && $amount !== 0) return $symbol ? "KSh 0.00" : "0.00";
        $formatted = number_format($amount, 2);
        return $symbol ? "KSh {$formatted}" : $formatted;
    }

    /**
     * Format date in a readable format
     */
    public static function formatDate($date, $format = 'M d, Y')
    {
        if (!$date) return 'N/A';
        try {
            return Carbon::parse($date)->format($format);
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }

    /**
     * Format date with time
     */
    public static function formatDateTime($date)
    {
        if (!$date) return 'N/A';
        try {
            return Carbon::parse($date)->format('M d, Y H:i:s');
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }

    /**
     * Generate order number
     */
    public static function generateOrderNumber()
    {
        $year = date('Y');
        $month = date('m');
        $random = strtoupper(substr(uniqid(), -6));
        return "ORD-{$year}{$month}-{$random}";
    }

    /**
     * Generate payment number
     */
    public static function generatePaymentNumber()
    {
        $year = date('Y');
        $month = date('m');
        $random = strtoupper(substr(uniqid(), -6));
        return "PAY-{$year}{$month}-{$random}";
    }

    /**
     * Generate student registration number
     */
    public static function generateRegistrationNumber()
    {
        $year = date('Y');
        $lastStudent = User::where('user_type', 'student')
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastStudent && $lastStudent->registration_number) {
            $lastNumber = (int) substr($lastStudent->registration_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "FOCUS/{$year}/" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate product SKU
     */
    public static function generateSku($name, $source)
    {
        $prefix = $source === 'tatua' ? 'TAT' : 'BKS';
        $base = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 5));
        $random = strtoupper(substr(uniqid(), -4));

        $sku = $prefix . '-' . $base . '-' . $random;

        // Ensure uniqueness
        while (Product::where('sku', $sku)->exists()) {
            $random = strtoupper(substr(uniqid(), -4));
            $sku = $prefix . '-' . $base . '-' . $random;
        }

        return $sku;
    }

    /**
     * Get user type badge class
     */
    public static function getUserTypeBadge($userType)
    {
        $badges = [
            'student' => 'badge-info',
            'associate' => 'badge-primary',
            'stem' => 'badge-success',
            'cmf' => 'badge-success',
            'tatua_staff' => 'badge-warning',
            'bookstalls_staff' => 'badge-warning',
            'admin' => 'badge-danger',
            'super_admin' => 'badge-dark',
        ];

        return $badges[$userType] ?? 'badge-secondary';
    }

    /**
     * Get order status badge class
     */
    public static function getOrderStatusBadge($status)
    {
        $badges = [
            'pending' => 'badge-warning',
            'approved' => 'badge-info',
            'processing' => 'badge-primary',
            'ready_for_pickup' => 'badge-success',
            'delivered' => 'badge-success',
            'cancelled' => 'badge-danger',
        ];

        return $badges[$status] ?? 'badge-secondary';
    }

    /**
     * Get payment status badge class
     */
    public static function getPaymentStatusBadge($status)
    {
        $badges = [
            'unpaid' => 'badge-danger',
            'partially_paid' => 'badge-warning',
            'fully_paid' => 'badge-success',
        ];

        return $badges[$status] ?? 'badge-secondary';
    }

    /**
     * Calculate percentage
     */
    public static function calculatePercentage($part, $total)
    {
        if ($total == 0) return 0;
        return round(($part / $total) * 100, 2);
    }

    /**
     * Truncate text with ellipsis
     */
    public static function truncate($text, $length = 100, $ellipsis = '...')
    {
        if (!$text) return '';
        if (strlen($text) <= $length) return $text;
        return substr($text, 0, $length) . $ellipsis;
    }

    /**
     * Get product image URL
     */
    public static function getProductImage($product)
    {
        if ($product && $product->image && Storage::disk('public')->exists($product->image)) {
            return Storage::url($product->image);
        }
        return asset('images/placeholder.png');
    }

    /**
     * Get user full name
     */
    public static function getUserFullName($user)
    {
        if (!$user) return 'N/A';
        return "{$user->first_name} {$user->last_name}";
    }

    /**
     * Get user initials
     */
    public static function getUserInitials($user)
    {
        if (!$user) return '?';
        return strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
    }

    /**
     * Format phone number
     */
    public static function formatPhoneNumber($phone)
    {
        if (!$phone) return 'N/A';

        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Format for Kenya numbers
        if (strlen($phone) == 9) {
            return '0' . substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
        } elseif (strlen($phone) == 10) {
            return substr($phone, 0, 4) . ' ' . substr($phone, 4, 3) . ' ' . substr($phone, 7);
        } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '254') {
            return '0' . substr($phone, 3, 3) . ' ' . substr($phone, 6, 3) . ' ' . substr($phone, 9);
        }

        return $phone;
    }

    /**
     * Check if user has reached 50% payment threshold
     */
    public static function hasReachedFiftyPercent($paidAmount, $totalAmount)
    {
        if ($totalAmount == 0) return false;
        $percentage = ($paidAmount / $totalAmount) * 100;
        return $percentage >= 50;
    }

    /**
     * Get remaining balance
     */
    public static function getRemainingBalance($total, $paid)
    {
        $remaining = $total - $paid;
        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * Generate random password
     */
    public static function generateRandomPassword($length = 10)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $password;
    }

    /**
     * Get product source label
     */
    public static function getProductSourceLabel($source)
    {
        return $source === 'tatua' ? 'TATUA Merchandise' : 'Bookstalls Collection';
    }

    /**
     * Get product source icon
     */
    public static function getProductSourceIcon($source)
    {
        return $source === 'tatua' ? 'fa-tshirt' : 'fa-book';
    }

    /**
     * Calculate stock value
     */
    public static function calculateStockValue($product)
    {
        if (!$product || !$product->stock) return 0;
        $studentPrice = $product->getPrice('student');
        return $product->stock->quantity * $studentPrice;
    }

    /**
     * Format file size
     */
    public static function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return '1 byte';
        } else {
            return '0 bytes';
        }
    }

    /**
     * Get time ago
     */
    public static function timeAgo($datetime)
    {
        if (!$datetime) return 'N/A';
        try {
            return Carbon::parse($datetime)->diffForHumans();
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }

    /**
     * Get dashboard stats
     */
    public static function getDashboardStats()
    {
        return [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_products' => Product::lowStock()->count(),
            'total_students' => User::where('user_type', 'student')->count(),
            'total_associates' => User::where('user_type', 'associate')->count(),
            'total_staff' => User::whereIn('user_type', ['tatua_staff', 'bookstalls_staff'])->count(),
        ];
    }
}

// ============================================
// GLOBAL HELPER FUNCTIONS (ONLY ONCE)
// ============================================

if (!function_exists('formatMoney')) {
    function formatMoney($amount, $symbol = true)
    {
        return \App\Helpers\Helpers::formatMoney($amount, $symbol);
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'M d, Y')
    {
        return \App\Helpers\Helpers::formatDate($date, $format);
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($date)
    {
        return \App\Helpers\Helpers::formatDateTime($date);
    }
}

if (!function_exists('getUserFullName')) {
    function getUserFullName($user)
    {
        return \App\Helpers\Helpers::getUserFullName($user);
    }
}

if (!function_exists('getUserInitials')) {
    function getUserInitials($user)
    {
        return \App\Helpers\Helpers::getUserInitials($user);
    }
}

if (!function_exists('getOrderStatusBadge')) {
    function getOrderStatusBadge($status)
    {
        return \App\Helpers\Helpers::getOrderStatusBadge($status);
    }
}

if (!function_exists('getPaymentStatusBadge')) {
    function getPaymentStatusBadge($status)
    {
        return \App\Helpers\Helpers::getPaymentStatusBadge($status);
    }
}

if (!function_exists('generateOrderNumber')) {
    function generateOrderNumber()
    {
        return \App\Helpers\Helpers::generateOrderNumber();
    }
}

if (!function_exists('generatePaymentNumber')) {
    function generatePaymentNumber()
    {
        return \App\Helpers\Helpers::generatePaymentNumber();
    }
}

if (!function_exists('calculatePercentage')) {
    function calculatePercentage($part, $total)
    {
        return \App\Helpers\Helpers::calculatePercentage($part, $total);
    }
}

if (!function_exists('truncate')) {
    function truncate($text, $length = 100, $ellipsis = '...')
    {
        return \App\Helpers\Helpers::truncate($text, $length, $ellipsis);
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($datetime)
    {
        return \App\Helpers\Helpers::timeAgo($datetime);
    }
}
