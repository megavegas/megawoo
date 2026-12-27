<?php
/**
 * CSV / XLSX / SpreadsheetML import and export without Composer.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Excel
{
    public static function download_csv(string $filename, array $headers, array $rows): void
    {
        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, $headers);
        foreach ($rows as $row) {
            $line = [];
            foreach ($headers as $key) {
                $line[] = isset($row[$key]) ? (string) $row[$key] : '';
            }
            fputcsv($out, $line);
        }
        fclose($out);
        exit;
    }

    public static function download_xls(string $filename, array $headers, array $rows): void
    {
        nocache_headers();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        echo '<Worksheet ss:Name="MegaWoo"><Table>';
        echo '<Row>';
        foreach ($headers as $header) {
            echo '<Cell><Data ss:Type="String">' . self::xml($header) . '</Data></Cell>';
        }
        echo '</Row>';
        foreach ($rows as $row) {
            echo '<Row>';
            foreach ($headers as $key) {
                $value = isset($row[$key]) ? (string) $row[$key] : '';
                $type = is_numeric($value) && $value !== '' ? 'Number' : 'String';
                echo '<Cell><Data ss:Type="' . $type . '">' . self::xml($value) . '</Data></Cell>';
            }
            echo '</Row>';
        }
        echo '</Table></Worksheet></Workbook>';
        exit;
    }

    /**
     * @return array{headers:array<int,string>,rows:array<int,array<string,string>>}|WP_Error
     */
    public static function parse_upload(array $file)
    {
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return new WP_Error('megawoo_no_file', 'فایل اکسل انتخاب نشده است.');
        }
        $name = isset($file['name']) ? (string) $file['name'] : '';
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $raw = file_get_contents($file['tmp_name']);
        if ($raw === false) {
            return new WP_Error('megawoo_read', 'خواندن فایل ممکن نشد.');
        }

        if ($ext === 'xlsx' || strncmp($raw, "PK", 2) === 0) {
            $matrix = self::parse_xlsx($file['tmp_name']);
        } elseif (in_array($ext, ['xls', 'xml'], true) || strpos(ltrim($raw), '<') === 0) {
            $matrix = self::parse_spreadsheetml($raw);
        } else {
            $matrix = self::parse_csv($raw);
        }

        if (is_wp_error($matrix)) {
            return $matrix;
        }
        if (count($matrix) < 2) {
            return new WP_Error('megawoo_empty', 'فایل خالی است یا فقط سرستون دارد.');
        }

        $headers = array_map([self::class, 'normalize_header'], $matrix[0]);
        $rows = [];
        for ($i = 1, $n = count($matrix); $i < $n; $i++) {
            $assoc = [];
            $empty = true;
            foreach ($headers as $col => $header) {
                if ($header === '') {
                    continue;
                }
                $value = isset($matrix[$i][$col]) ? trim((string) $matrix[$i][$col]) : '';
                if ($value !== '') {
                    $empty = false;
                }
                $assoc[$header] = $value;
            }
            if (!$empty) {
                $rows[] = $assoc;
            }
        }

        return ['headers' => $headers, 'rows' => $rows];
    }

    public static function normalize_header(string $header): string
    {
        $header = trim(preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header);
        $map = [
            'id' => 'id',
            'شناسه' => 'id',
            'sku' => 'sku',
            'کد' => 'sku',
            'کد کالا' => 'sku',
            'name' => 'name',
            'نام' => 'name',
            'نام کالا' => 'name',
            'regular_price' => 'regular_price',
            'قیمت' => 'regular_price',
            'قیمت عادی' => 'regular_price',
            'sale_price' => 'sale_price',
            'قیمت فروش' => 'sale_price',
            'قیمت ویژه' => 'sale_price',
            'stock_quantity' => 'stock_quantity',
            'موجودی' => 'stock_quantity',
            'stock_status' => 'stock_status',
            'وضعیت موجودی' => 'stock_status',
            'manage_stock' => 'manage_stock',
            'مدیریت موجودی' => 'manage_stock',
        ];
        $key = function_exists('mb_strtolower') ? mb_strtolower($header, 'UTF-8') : strtolower($header);
        return $map[$key] ?? $map[$header] ?? sanitize_key($header);
    }

    /**
     * @return array<int,array<int,string>>
     */
    private static function parse_csv(string $raw): array
    {
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        $raw = str_replace(["\r\n", "\r"], "\n", $raw);
        $first = strtok($raw, "\n");
        $delimiter = ',';
        if (is_string($first) && substr_count($first, ';') > substr_count($first, ',')) {
            $delimiter = ';';
        }
        $lines = explode("\n", $raw);
        $matrix = [];
        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }
            $matrix[] = str_getcsv($line, $delimiter);
        }
        return $matrix;
    }

    /**
     * @return array<int,array<int,string>>|WP_Error
     */
    private static function parse_xlsx(string $path)
    {
        if (!class_exists('ZipArchive')) {
            return new WP_Error('megawoo_zip', 'افزونه Zip روی سرور فعال نیست. فایل را به صورت CSV ذخیره کنید.');
        }
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return new WP_Error('megawoo_xlsx', 'فایل اکسل باز نشد.');
        }
        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if (is_string($sharedXml) && $sharedXml !== '') {
            $sx = @simplexml_load_string($sharedXml);
            if ($sx) {
                foreach ($sx->si as $si) {
                    $shared[] = self::xlsx_text($si);
                }
            }
        }
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if (!is_string($sheetXml) || $sheetXml === '') {
            return new WP_Error('megawoo_sheet', 'برگه اول فایل اکسل پیدا نشد.');
        }
        $sheet = @simplexml_load_string($sheetXml);
        if (!$sheet) {
            return new WP_Error('megawoo_sheet_xml', 'ساختار برگه اکسل خوانده نشد.');
        }
        $matrix = [];
        foreach ($sheet->sheetData->row as $row) {
            $line = [];
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $idx = self::column_index($ref);
                $type = (string) $cell['t'];
                $value = '';
                if ($type === 's') {
                    $s = (int) $cell->v;
                    $value = $shared[$s] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = self::xlsx_text($cell->is);
                } else {
                    $value = isset($cell->v) ? (string) $cell->v : '';
                }
                $line[$idx] = $value;
            }
            if (!empty($line)) {
                ksort($line);
                $max = max(array_keys($line));
                $filled = [];
                for ($i = 0; $i <= $max; $i++) {
                    $filled[$i] = $line[$i] ?? '';
                }
                $matrix[] = $filled;
            }
        }
        return $matrix;
    }

    private static function xlsx_text($node): string
    {
        if (!$node) {
            return '';
        }
        if (isset($node->t)) {
            return (string) $node->t;
        }
        $text = '';
        if (isset($node->r)) {
            foreach ($node->r as $run) {
                $text .= (string) $run->t;
            }
        }
        return $text;
    }

    private static function column_index(string $cellRef): int
    {
        $letters = preg_replace('/\d+/', '', strtoupper($cellRef)) ?? 'A';
        $n = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $n = $n * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $n - 1);
    }

    /**
     * @return array<int,array<int,string>>|WP_Error
     */
    private static function parse_spreadsheetml(string $raw)
    {
        $xml = @simplexml_load_string($raw);
        if (!$xml) {
            return new WP_Error('megawoo_xls', 'فایل اکسل XML خوانده نشد. از CSV یا xlsx استفاده کنید.');
        }
        $xml->registerXPathNamespace('ss', 'urn:schemas-microsoft-com:office:spreadsheet');
        $rows = $xml->xpath('//ss:Worksheet/ss:Table/ss:Row');
        if (!$rows) {
            $rows = $xml->xpath('//*[local-name()="Row"]');
        }
        $matrix = [];
        foreach ($rows as $row) {
            $line = [];
            $cells = $row->xpath('./*[local-name()="Cell"]');
            $col = 0;
            foreach ($cells as $cell) {
                $indexAttr = $cell->attributes('urn:schemas-microsoft-com:office:spreadsheet');
                if ($indexAttr && isset($indexAttr['Index'])) {
                    $col = ((int) $indexAttr['Index']) - 1;
                }
                $data = $cell->xpath('./*[local-name()="Data"]');
                $line[$col] = $data ? (string) $data[0] : '';
                $col++;
            }
            if (!empty($line)) {
                ksort($line);
                $matrix[] = array_values($line);
            }
        }
        return $matrix;
    }

    private static function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
