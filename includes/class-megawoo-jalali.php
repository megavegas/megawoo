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

    public static function format_timestamp(int $timestamp, string $calendar = 'jalali', string $timezone = 'Asia/Tehran', string $gregorian_format = 'Y/m/d'): string
    {
        $dt = (new DateTimeImmutable('@' . $timestamp))->setTimezone(new DateTimeZone($timezone));
        if ($calendar === 'hijri') {
            [$hy, $hm, $hd] = self::gregorian_to_hijri((int) $dt->format('Y'), (int) $dt->format('n'), (int) $dt->format('j'));
            return sprintf('%04d/%02d/%02d', $hy, $hm, $hd);
        }
        if ($calendar !== 'jalali') {
            return $dt->format($gregorian_format);
        }
        [$jy, $jm, $jd] = self::gregorian_to_jalali((int) $dt->format('Y'), (int) $dt->format('n'), (int) $dt->format('j'));
        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    public static function format_order_date($order, string $calendar = 'jalali', string $timezone = 'Asia/Tehran', string $gregorian_format = 'Y/m/d'): string
    {
        if (!is_object($order) || !method_exists($order, 'get_date_created')) {
            return '-';
        }
        $created = $order->get_date_created();
        if (!$created || !method_exists($created, 'getTimestamp')) {
            return '-';
        }
        return self::format_timestamp((int) $created->getTimestamp(), $calendar, $timezone, $gregorian_format);
    }

    /**
     * Kuwaiti algorithm. Suitable for invoice display, not religious moon-sighting.
     *
     * @return array{0:int,1:int,2:int}
     */
    public static function gregorian_to_hijri(int $gy, int $gm, int $gd): array
    {
        $jd = self::gregorian_to_jd($gy, $gm, $gd);
        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;
        $j = (intdiv(10985 - $l, 5316)) * (intdiv(50 * $l, 17719)) + (intdiv($l, 5670)) * (intdiv(43 * $l, 15238));
        $l = $l - (intdiv(30 - $j, 15)) * (intdiv(17719 * $j, 50)) - (intdiv($j, 16)) * (intdiv(15238 * $j, 43)) + 29;
        $hm = intdiv(24 * $l, 709);
        $hd = $l - intdiv(709 * $hm, 24);
        $hy = 30 * $n + $j - 30;
        return [$hy, $hm, $hd];
    }

    private static function gregorian_to_jd(int $y, int $m, int $d): int
    {
        $a = intdiv(14 - $m, 12);
        $y2 = $y + 4800 - $a;
        $m2 = $m + 12 * $a - 3;
        return $d + intdiv(153 * $m2 + 2, 5) + 365 * $y2 + intdiv($y2, 4) - intdiv($y2, 100) + intdiv($y2, 400) - 32045;
    }
}
