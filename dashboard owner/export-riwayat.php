<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
require __DIR__ . '/../app/order-queue.php';

$month = $_GET['bulan'] ?? '';
$search = $_GET['cari'] ?? '';
if (!is_string($month) || ($month !== '' && !preg_match('/\A\d{4}-(0[1-9]|1[0-2])\z/', $month))
    || !is_string($search)) {
    http_response_code(400);
    exit('Filter ekspor tidak valid.');
}
$search = trim(substr($search, 0, 120));
$orders = array_values(array_filter(loadOrderQueue('scheduled', history: true), static function (array $order) use ($month, $search): bool {
    $handedAt = orderLocalTime($order['handed_at']);
    $matchesMonth = $month === '' || $handedAt->format('Y-m') === $month;
    $matchesSearch = $search === '' || stripos($order['order_no'] . ' ' . $order['customer_name'], $search) !== false;
    return $matchesMonth && $matchesSearch;
}));

function excelXml(string $value): string
{
    $cleanValue = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';
    return htmlspecialchars($cleanValue, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function excelColumn(int $number): string
{
    return chr(64 + $number);
}

function excelTextCell(int $row, int $column, string $value, int $style = 0): string
{
    $reference = excelColumn($column) . $row;
    return '<c r="' . $reference . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
        . excelXml($value) . '</t></is></c>';
}

function excelAmountCell(int $row, int $column, string $amount): string
{
    $reference = excelColumn($column) . $row;
    return '<c r="' . $reference . '" s="2"><v>' . excelXml($amount) . '</v></c>';
}

$headers = ['Nomor Pesanan', 'Nama Pemesan', 'Rincian Produk', 'Waktu Penyerahan (WITA)', 'Status', 'Status Pembayaran', 'Estimasi Total (Rp)'];
$sheetRows = '<row r="1">';
foreach ($headers as $index => $header) {
    $sheetRows .= excelTextCell(1, $index + 1, $header, 1);
}
$sheetRows .= '</row>';

foreach ($orders as $index => $order) {
    $rowNumber = $index + 2;
    $items = implode("\n", array_map(
        static fn (array $item): string => $item['name'] . ' — ' . $item['quantity'] . ' — ' . $item['subtotal'],
        $order['items']
    ));
    $handedAt = orderLocalTime($order['handed_at'])->format('d/m/Y H.i');
    $sheetRows .= '<row r="' . $rowNumber . '">'
        . excelTextCell($rowNumber, 1, $order['order_no'])
        . excelTextCell($rowNumber, 2, $order['customer_name'])
        . excelTextCell($rowNumber, 3, $items)
        . excelTextCell($rowNumber, 4, $handedAt)
        . excelTextCell($rowNumber, 5, 'Diambil')
        . excelTextCell($rowNumber, 6, orderPaymentStatusLabel($order['payment_sale']))
        . excelAmountCell($rowNumber, 7, decimalMoney(moneyCents($order['estimated_total'])))
        . '</row>';
}

$lastRow = count($orders) + 1;
$worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
    . '<dimension ref="A1:G' . $lastRow . '"/><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
    . '<sheetFormatPr defaultRowHeight="18"/><cols>'
    . '<col min="1" max="1" width="22" customWidth="1"/><col min="2" max="2" width="28" customWidth="1"/>'
    . '<col min="3" max="3" width="54" customWidth="1"/><col min="4" max="4" width="24" customWidth="1"/>'
    . '<col min="5" max="6" width="22" customWidth="1"/><col min="7" max="7" width="22" customWidth="1"/>'
    . '</cols><sheetData>' . $sheetRows . '</sheetData><autoFilter ref="A1:G' . $lastRow . '"/></worksheet>';

$parts = [
    '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
    '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
    'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets><sheet name="Riwayat Pesanan" sheetId="1" r:id="rId1"/></sheets></workbook>',
    'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
    'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;Rp&quot; #,##0.00"/></numFmts>'
        . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font></fonts>'
        . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF184C3A"/><bgColor indexed="64"/></patternFill></fill></fills>'
        . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
        . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        . '<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
        . '<xf numFmtId="0" fontId="1" fillId="1" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
        . '<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs>'
        . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>',
    'xl/worksheets/sheet1.xml' => $worksheet,
];

$temporaryFile = tempnam(sys_get_temp_dir(), 'berkat-riwayat-');
if ($temporaryFile === false) {
    throw new RuntimeException('Berkas ekspor tidak dapat disiapkan.');
}
$archive = new ZipArchive();
try {
    if ($archive->open($temporaryFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException('Berkas Excel tidak dapat dibuat.');
    }
    foreach ($parts as $name => $contents) {
        if (!$archive->addFromString($name, $contents)) {
            throw new RuntimeException('Isi berkas Excel tidak dapat disiapkan.');
        }
    }
    $archive->close();
    $contents = file_get_contents($temporaryFile);
} finally {
    if (is_file($temporaryFile)) {
        unlink($temporaryFile);
    }
}

if ($contents === false) {
    throw new RuntimeException('Berkas Excel tidak dapat dibaca.');
}
$filename = $month === '' ? 'riwayat-pesanan.xlsx' : 'riwayat-pesanan-' . $month . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
echo $contents;
