<?php
/**
 * Jalali calendar helpers. Day boundary uses Asia/Tehran.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Jalali
{
    public static function tehran_now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone('Asia/Tehran'));
    }

    /**
     * @return array{0:int,1:int,2:int}
     */
    public static function gregorian_to_jalali(int $gy, int $gm, int $gd): array
    {
        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) + $gd + $g_d_m[$gm - 1];
        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;
        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }
        if ($days < 186) {
            $jm = 1 + intdiv($days, 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + intdiv($days - 186, 30);
            $jd = 1 + (($days - 186) % 30);
        }
        return [$jy, $jm, $jd];
    }

    public static function format_timestamp(int $timestamp, string $calendar = 'jalali'): string
    {
        $dt = (new DateTimeImmutable('@' . $timestamp))->setTimezone(new DateTimeZone('Asia/Tehran'));
        if ($calendar !== 'jalali') {
            return $dt->format('Y/m/d');
        }
        [$jy, $jm, $jd] = self::gregorian_to_jalali((int) $dt->format('Y'), (int) $dt->format('n'), (int) $dt->format('j'));
        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    public static function format_order_date($order, string $calendar = 'jalali'): string
    {
        if (!is_object($order) || !method_exists($order, 'get_date_created')) {
            return '-';
        }
        $created = $order->get_date_created();
        if (!$created || !method_exists($created, 'getTimestamp')) {
            return '-';
        }
        return self::format_timestamp((int) $created->getTimestamp(), $calendar);
    }
}
