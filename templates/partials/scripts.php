<?php if (!defined('ABSPATH')) { exit; } ?>
<script src="<?php echo esc_url(MEGAWOO_URL . 'assets/js/html2canvas.min.js'); ?>"></script>
<script src="<?php echo esc_url(MEGAWOO_URL . 'assets/js/jspdf.umd.min.js'); ?>"></script>
<script>
function downloadPDF() {
    var btn = document.querySelector('.btn-download');
    var originalText = btn.innerHTML;
    btn.innerHTML = <?php echo wp_json_encode(megawoo_t('creating_pdf')); ?>;
    btn.disabled = true;
    var element = document.querySelector('.invoice-container');
    var invoiceNumber = <?php echo wp_json_encode($data['invoice_number']); ?>;
    var orientation = <?php echo wp_json_encode($data['orientation'] ?? 'portrait'); ?>;
    var toolbar = document.querySelector('.print-toolbar');
    if (toolbar) { toolbar.style.display = 'none'; }
    document.body.style.paddingTop = '0';
    var start = function () {
        html2canvas(element, { scale: 2, useCORS: true, logging: false, backgroundColor: '#ffffff' }).then(function (canvas) {
            var jsPDF = window.jspdf.jsPDF;
            var pdf = new jsPDF(orientation === 'landscape' ? 'l' : 'p', 'mm', 'a4');
            var imgWidth = orientation === 'landscape' ? 297 : 210;
            var pageHeight = orientation === 'landscape' ? 210 : 297;
            var imgHeight = (canvas.height * imgWidth) / canvas.width;
            var heightLeft = imgHeight;
            var position = 0;
            var img = canvas.toDataURL('image/jpeg', 0.95);
            pdf.addImage(img, 'JPEG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
            while (heightLeft > 0) {
                position = heightLeft - imgHeight;
                pdf.addPage();
                pdf.addImage(img, 'JPEG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
            }
            pdf.save('invoice-' + invoiceNumber + '.pdf');
            if (toolbar) { toolbar.style.display = 'flex'; }
            document.body.style.paddingTop = '74px';
            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(function () {
            alert(<?php echo wp_json_encode(megawoo_t('pdf_error')); ?>);
            if (toolbar) { toolbar.style.display = 'flex'; }
            document.body.style.paddingTop = '74px';
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    };
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(start);
    } else {
        start();
    }
}
</script>
