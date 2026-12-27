<?php
/**
 * Invoice template catalog.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Templates
{
    public static function all(): array
    {
        return [
            'classic' => [
                'label' => 'رسمی کلاسیک',
                'desc' => 'کادر فروشنده و خریدار، جدول کالا، شبیه فاکتور رسمی همتالونز.',
                'orientation' => 'portrait',
            ],
            'compact' => [
                'label' => 'فشرده',
                'desc' => 'فاصله کمتر برای سفارش‌هایی که اقلام زیاد دارند.',
                'orientation' => 'portrait',
            ],
            'modern' => [
                'label' => 'مدرن کارتی',
                'desc' => 'کارت‌های جدا برای طرفین و ردیف‌های کالا، بدون جدول سنگین.',
                'orientation' => 'portrait',
            ],
            'tax' => [
                'label' => 'مالیاتی',
                'desc' => 'ستون تخفیف، مبلغ پس از تخفیف و مالیات، مناسب سند مالیاتی.',
                'orientation' => 'portrait',
            ],
            'receipt' => [
                'label' => 'رسید فروشگاهی',
                'desc' => 'نوار باریک شبیه رسید صندوق، مناسب چاپ سریع.',
                'orientation' => 'portrait',
            ],
            'brand' => [
                'label' => 'سربرگ برند',
                'desc' => 'نوار رنگی بالا با لوگو و مشخصات شرکت.',
                'orientation' => 'portrait',
            ],
            'minimal' => [
                'label' => 'مینیمال',
                'desc' => 'سفید و خلوت، مناسب چاپ سیاه‌وسفید.',
                'orientation' => 'portrait',
            ],
            'ledger' => [
                'label' => 'دفتری',
                'desc' => 'خطوط حسابداری و جمع‌های ردیفی شبیه دفتر فروش.',
                'orientation' => 'portrait',
            ],
            'bilingual' => [
                'label' => 'دو زبانه',
                'desc' => 'برچسب فارسی و انگلیسی برای خریدار سازمانی یا خارجی.',
                'orientation' => 'portrait',
            ],
            'landscape' => [
                'label' => 'افقی عمده',
                'desc' => 'صفحه افقی با ستون‌های بیشتر برای فروش عمده.',
                'orientation' => 'landscape',
            ],
        ];
    }

    public static function ids(): array
    {
        return array_keys(self::all());
    }

    public static function sanitize(string $id): string
    {
        return in_array($id, self::ids(), true) ? $id : 'classic';
    }

    public static function current(?array $settings = null): string
    {
        $settings = $settings ?? MegaWoo_Settings::get();
        return self::sanitize((string) ($settings['invoice_template'] ?? 'classic'));
    }

    public static function meta(string $id): array
    {
        $all = self::all();
        $id = self::sanitize($id);
        return $all[$id];
    }

    public static function file(string $id): string
    {
        $id = self::sanitize($id);
        return MEGAWOO_DIR . 'templates/invoices/' . $id . '.php';
    }
}
