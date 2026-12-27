(function ($) {
    function openMedia(targetId, previewKey) {
        var frame = wp.media({
            title: 'انتخاب تصویر',
            button: { text: 'استفاده از این تصویر' },
            multiple: false
        });
        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            $('#' + targetId).val(attachment.id);
            var url = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;
            $('[data-preview="' + previewKey + '"]').html('<img src="' + url + '" alt="">');
        });
        frame.open();
    }

    $(document).on('click', '.megawoo-pick-media', function (e) {
        e.preventDefault();
        openMedia($(this).data('target'), $(this).data('preview'));
    });

    $(document).on('click', '.megawoo-clear-media', function (e) {
        e.preventDefault();
        $('#' + $(this).data('target')).val('0');
        $('[data-preview="' + $(this).data('preview') + '"]').empty();
    });

    $(document).on('click', '.megawoo-save-row', function () {
        var $btn = $(this);
        var $row = $btn.closest('tr');
        var $status = $row.find('.megawoo-row-status');
        $btn.prop('disabled', true);
        $status.text('در حال ذخیره...');
        $.post(MegaWooAdmin.ajax, {
            action: 'megawoo_save_product',
            nonce: MegaWooAdmin.nonce,
            id: $row.data('id'),
            regular_price: $row.find('[data-field="regular_price"]').val(),
            sale_price: $row.find('[data-field="sale_price"]').val(),
            stock_quantity: $row.find('[data-field="stock_quantity"]').val(),
            stock_status: $row.find('[data-field="stock_status"]').val(),
            manage_stock: 'yes'
        }).done(function (res) {
            $status.text(res && res.success ? 'ذخیره شد' : ((res.data && res.data.message) || 'خطا'));
        }).fail(function (xhr) {
            var msg = 'ذخیره نشد';
            if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                msg = xhr.responseJSON.data.message;
            }
            $status.text(msg);
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });
})(jQuery);
