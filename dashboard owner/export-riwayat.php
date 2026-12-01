<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
require __DIR__ . '/../app/order-queue.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    rejectAuthRequest(405, 'Metode tidak didukung.');
}
[$month, $search] = orderHistoryFilters($_GET);

function excelXml(string $value): string
{
    // Protect literal text that Excel would otherwise decode as an OOXML escape.
    $value = preg_replace('/_(?=x[0-9a-f]{4}_)/i', '_x005F_', $value) ?? $value;
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE | ENT_DISALLOWED, 'UTF-8');
}

function excelColumn(int $number): string
{
    return chr(64 + $number);
}

function excelTextCell(int $row, int $column, string $value, int $style = 2): string
{
    $reference = excelColumn($column) . $row;
    return '<c r="' . $reference . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
        . excelXml($value) . '</t></is></c>';
}

function excelAmountCell(int $row, int $column, string $amount): string
{
    $reference = excelColumn($column) . $row;
    return '<c r="' . $reference . '" s="4" t="n"><v>' . $amount . '</v></c>';
}

function excelWrappedLines(string $value, int $width): int
{
    $count = 0;
    foreach (explode("\n", $value) as $line) {
        $count += max(1, (int) ceil(mb_strwidth($line, 'UTF-8') / $width));
    }
    return $count;
}

function excelHistorySheetParts(array $orders, string $kind, int $id, string $tableName): array
{
    $headers = ['Nomor Pesanan', 'Nama Pemesan', 'Rincian Produk', 'Waktu Penyerahan (WITA)', 'Status', 'Status Pembayaran', 'Estimasi Total (Rp)'];
    $sheetRows = '<row r="1" ht="27" customHeight="1">';
    $tableColumns = '';
    foreach ($headers as $index => $header) {
        $column = $index + 1;
        $sheetRows .= excelTextCell(1, $column, $header, 1);
        $tableColumns .= '<tableColumn id="' . $column . '" name="' . excelXml($header) . '"/>';
    }
    $sheetRows .= '</row>';

    foreach ($orders as $index => $order) {
        $rowNumber = $index + 2;
        $items = implode("\n", array_map(
            static fn (array $item): string => $item['name'] . ' — ' . $item['quantity'] . ' — ' . $item['subtotal'],
            $order['items']
        ));
        $handedAt = orderLocalTime($order['handed_at'])->format('d/m/Y H.i');
        $lines = max(excelWrappedLines($order['customer_name'], 29), excelWrappedLines($items, 53));
        $height = min(409, 15 * $lines + 7);
        $sheetRows .= '<row r="' . $rowNumber . '" ht="' . $height . '" customHeight="1">'
            . excelTextCell($rowNumber, 1, $order['order_no'])
            . excelTextCell($rowNumber, 2, $order['customer_name'], 3)
            . excelTextCell($rowNumber, 3, $items, 3)
            . excelTextCell($rowNumber, 4, $handedAt)
            . excelTextCell($rowNumber, 5, orderStatusLabel($order['status'], $kind, $order['fulfillment_method']))
            . excelTextCell($rowNumber, 6, orderPaymentStatusLabel($order['payment_sale']))
            . excelAmountCell($rowNumber, 7, decimalMoney(moneyCents($order['estimated_total'])))
            . '</row>';
    }

    $lastRow = count($orders) + 1;
    $tableRange = 'A1:G' . max(2, $lastRow);
    $columns = '';
    foreach ([34, 34, 62, 30, 15, 26, 25] as $index => $width) {
        $column = $index + 1;
        $columns .= '<col min="' . $column . '" max="' . $column . '" width="' . $width . '" customWidth="1"/>';
    }
    $worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<dimension ref="A1:G' . $lastRow . '"/><sheetViews><sheetView workbookViewId="0" showGridLines="0">'
        . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
        . '<selection pane="bottomLeft" activeCell="A2" sqref="A2"/></sheetView></sheetViews>'
        . '<sheetFormatPr defaultRowHeight="22"/><cols>' . $columns . '</cols>'
        . '<sheetData>' . $sheetRows . '</sheetData><tableParts count="1"><tablePart r:id="rId1"/></tableParts></worksheet>';

    // Excel uses a blank insert slot for an empty table, without a worksheet data row.
    $table = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<table xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" id="' . $id
        . '" name="' . $tableName . '" displayName="' . $tableName . '"'
        . ' ref="' . $tableRange . '" totalsRowShown="0"' . ($orders ? '' : ' insertRow="1"') . '>'
        . '<autoFilter ref="' . $tableRange . '"/><tableColumns count="' . count($headers) . '">' . $tableColumns . '</tableColumns>'
        . '<tableStyleInfo name="RiwayatHijau" showFirstColumn="0" showLastColumn="0" showRowStripes="1" showColumnStripes="0"/></table>';

    return [
        "xl/worksheets/sheet$id.xml" => $worksheet,
        "xl/worksheets/_rels/sheet$id.xml.rels" => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/table"'
            . ' Target="../tables/table' . $id . '.xml"/></Relationships>',
        "xl/tables/table$id.xml" => $table,
    ];
}

$parts = [
    '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/tables/table1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.table+xml"/>'
        . '<Override PartName="/xl/tables/table2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.table+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
    '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
    'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<bookViews><workbookView/></bookViews>'
        . '<sheets><sheet name="Riwayat Pesanan" sheetId="1" r:id="rId1"/>'
        . '<sheet name="Riwayat Pesanan Kasir" sheetId="2" r:id="rId2"/></sheets></workbook>',
    'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
        . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
    'xl/styles.xml' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;Rp&quot; #,##0.00"/></numFmts>
  <fonts count="2">
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
  </fonts>
  <fills count="3">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF184C3A"/><bgColor indexed="64"/></patternFill></fill>
  </fills>
  <borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="5">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="top"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
    <xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment vertical="top"/></xf>
  </cellXfs>
  <cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>
  <dxfs count="3">
    <dxf><font><b/><color rgb="FFFFFFFF"/></font><fill><patternFill><bgColor rgb="FF184C3A"/></patternFill></fill></dxf>
    <dxf><fill><patternFill><bgColor rgb="FFFFFFFF"/></patternFill></fill></dxf>
    <dxf><fill><patternFill><bgColor rgb="FFE8F5EE"/></patternFill></fill></dxf>
  </dxfs>
  <tableStyles count="1">
    <tableStyle name="RiwayatHijau" pivot="0" table="1" count="3">
      <tableStyleElement type="headerRow" dxfId="0"/>
      <tableStyleElement type="firstRowStripe" dxfId="1"/>
      <tableStyleElement type="secondRowStripe" dxfId="2"/>
    </tableStyle>
  </tableStyles>
</styleSheet>
XML,
];
foreach ([1 => ['scheduled', 'RiwayatPesanan'], 2 => ['intraday', 'RiwayatPesananKasir']] as $id => [$kind, $tableName]) {
    $orders = array_values(array_filter(orderQueue($kind, history: true, historyMonth: $month),
        static fn (array $order): bool => orderHistoryMatches($order, $search)));
    $parts += excelHistorySheetParts($orders, $kind, $id, $tableName);
}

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
    if (!$archive->close()) {
        throw new RuntimeException('Berkas Excel tidak dapat diselesaikan.');
    }
    $contents = file_get_contents($temporaryFile);
} finally {
    if (is_file($temporaryFile)) {
        unlink($temporaryFile);
    }
}

if ($contents === false) {
    throw new RuntimeException('Berkas Excel tidak dapat dibaca.');
}
$filename = 'riwayat-pesanan-' . $month . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
echo $contents;
