<?php

namespace App\Services;

class KHQRService
{
    /**
     * Generate KHQR payload (static merchant)
     */
    public static function generate(float $amount, string $invoice): string
    {
        $merchantName = 'MINI MART';
        $merchantCity = 'PHNOM PENH';
        $bakongId = 'minimart@bakong'; // ⚠️ replace with your real Bakong ID

        // KHQR (simplified & compatible)
        $payload = [
            '000201',
            '010212', // static
            '29380014bakong.gov.kh0108' . strlen($bakongId) . $bakongId,
            '52040000',
            '5303840', // USD
            '54' . str_pad(strlen(number_format($amount,2,'.','')),2,'0',STR_PAD_LEFT) . number_format($amount,2,'.',''),
            '5802KH',
            '59' . str_pad(strlen($merchantName),2,'0',STR_PAD_LEFT) . $merchantName,
            '60' . str_pad(strlen($merchantCity),2,'0',STR_PAD_LEFT) . $merchantCity,
            '62' . str_pad(strlen($invoice)+4,2,'0',STR_PAD_LEFT) . '0502' . $invoice,
            '6304'
        ];

        $raw = implode('', $payload);
        return $raw . self::crc16($raw);
    }

    /**
     * CRC16-CCITT
     */
    private static function crc16($str)
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($str); $i++) {
            $crc ^= ord($str[$i]) << 8;
            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000) ? ($crc << 1) ^ 0x1021 : $crc << 1;
                $crc &= 0xFFFF;
            }
        }
        return strtoupper(dechex($crc));
    }
}
