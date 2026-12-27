<?php
if (!defined('ABSPATH')) {
    exit;
}
$ready = trim((string) $settings['company_name']) !== '';
?>
<div class="wrap megawoo-wrap" dir="rtl">
    <h1>مگاوو</h1>
    <p class="megawoo-lead">فاکتور رسمی ووکامرس عادی، مثل فاکتور همتالونز. اطلاعات شرکت را یک‌بار وارد کنید، بعد فاکتور بگیرید یا قیمت و موجودی را عوض کنید.</p>

    <div class="megawoo-cards">
        <a class="megawoo-card" href="<?php echo esc_url(admin_url('admin.php?page=megawoo-settings')); ?>">
            <strong>تنظیمات شرکت</strong>
            <span>بازار، زبان، شناسه مالیاتی، حساب بانکی، لوگو و مهر</span>
        </a>
        <a class="megawoo-card" href="<?php echo esc_url(admin_url('admin.php?page=megawoo-invoices')); ?>">
            <strong>فاکتورها</strong>
            <span>مشاهده، چاپ و دانلود PDF</span>
        </a>
        <a class="megawoo-card" href="<?php echo esc_url(admin_url('admin.php?page=megawoo-templates')); ?>">
            <strong>مدل فاکتور</strong>
            <span>ده شیوه نمایش با فونت ایران‌سنس</span>
        </a>
        <a class="megawoo-card" href="<?php echo esc_url(admin_url('admin.php?page=megawoo-catalog')); ?>">
            <strong>قیمت و موجودی</strong>
            <span>ویرایش لیستی یا ورود و خروج اکسل</span>
        </a>
        <a class="megawoo-card" href="<?php echo esc_url(admin_url('admin.php?page=megawoo-help')); ?>">
            <strong>راهنما</strong>
            <span>نصب، تنظیم و کار روزانه</span>
        </a>
    </div>

    <?php if (!$ready) : ?>
        <div class="notice notice-warning"><p>هنوز نام شرکت در تنظیمات وارد نشده است. فاکتور تا آن زمان نام سایت را نشان می‌دهد.</p></div>
    <?php endif; ?>
</div>
