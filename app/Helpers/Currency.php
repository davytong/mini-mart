<?php

namespace App\Helpers;

class Currency
{
    public static function usd($amount)
    {
        return '$' . number_format($amount, 2);
    }

    public static function khr($amount)
    {
        $rate = config('pos.usd_to_khr');
        return number_format($amount * $rate) . ' ៛';
    }
}