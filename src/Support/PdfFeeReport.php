<?php
namespace App\Support;

use RuntimeException;

final class PdfFeeReport
{
    public static function create(array $fees, array $totals): string
    {
        $pages = array_chunk($fees, 28);
        if (!$pages) {
            $pages = [[]];
        }

        $pageStreams = [];
        foreach ($pages as $pageIndex => $pageFees) {
            $pageStreams[] = self::renderPage(
                $pageFees,
                $pageIndex,
                count($pages),
                count($fees),
                (float) ($totals['due'] ?? 0),
                (float) ($totals['paid'] ?? 0)
            );
        }

        return self::buildDocument($pageStreams);
    }

    private static function renderPage(
        array $fees,
        int $pageIndex,
        int $pageCount,
        int $recordCount,
        float $totalDue,
        float $totalPaid
    ): string {
        $stream = self::rectangle(0, 708, 612, 84, [0.04, 0.18, 0.38]);
        $stream .= self::text(42, 756, 'LITTLE STEPS NURSERY', 9, 'F2', [0.70, 0.85, 1.00]);
        $stream .= self::text(42, 733, 'Nursery fees payment report', 19, 'F2', [1.00, 1.00, 1.00]);
        $stream .= self::text(425, 754, 'GENERATED', 7, 'F2', [0.70, 0.85, 1.00]);
        $stream .= self::text(425, 737, date('M j, Y g:i A'), 8, 'F1', [1.00, 1.00, 1.00]);
        $stream .= self::text(425, 721, 'Page ' . ($pageIndex + 1) . ' of ' . $pageCount, 8, 'F1', [0.85, 0.92, 0.99]);

        if ($pageIndex === 0) {
            $stream .= self::summaryCard(42, 626, 'TOTAL AMOUNT DUE', number_format($totalDue, 0), [0.04, 0.46, 0.82]);
            $stream .= self::summaryCard(220, 626, 'TOTAL AMOUNT PAID', number_format($totalPaid, 0), [0.08, 0.62, 0.46]);
            $stream .= self::summaryCard(398, 626, 'OUTSTANDING BALANCE', number_format($totalDue - $totalPaid, 0), [0.88, 0.55, 0.13]);
            $stream .= self::text(42, 610, 'All ' . $recordCount . ' fee record(s)', 8, 'F1', [0.34, 0.45, 0.56]);
            $tableTop = 590;
        } else {
            $stream .= self::text(42, 684, 'Continued — ' . $recordCount . ' fee record(s) in this report', 8, 'F1', [0.34, 0.45, 0.56]);
            $tableTop = 660;
        }

        $stream .= self::rectangle(42, $tableTop - 20, 528, 22, [0.91, 0.96, 1.00]);
        $stream .= self::text(48, $tableTop - 13, 'PUPIL / CLASS', 7, 'F2', [0.25, 0.38, 0.52]);
        $stream .= self::text(230, $tableTop - 13, 'TERM', 7, 'F2', [0.25, 0.38, 0.52]);
        $stream .= self::text(327, $tableTop - 13, 'DUE', 7, 'F2', [0.25, 0.38, 0.52]);
        $stream .= self::text(401, $tableTop - 13, 'PAID', 7, 'F2', [0.25, 0.38, 0.52]);
        $stream .= self::text(474, $tableTop - 13, 'BALANCE', 7, 'F2', [0.25, 0.38, 0.52]);
        $stream .= self::text(540, $tableTop - 13, 'STATUS', 7, 'F2', [0.25, 0.38, 0.52]);

        if (!$fees) {
            $stream .= self::text(48, $tableTop - 48, 'There are no fee records to report.', 10, 'F1', [0.34, 0.45, 0.56]);
        }

        foreach ($fees as $index => $fee) {
            $rowY = $tableTop - 38 - ($index * 17);
            if ($index % 2 === 1) {
                $stream .= self::rectangle(42, $rowY - 5, 528, 17, [0.975, 0.985, 0.995]);
            }

            $pupil = self::fitText((string) $fee['pupil_name'] . ' / ' . (string) $fee['class_name'], 29);
            $term = self::fitText((string) $fee['term'], 16);
            $due = (float) $fee['amount_due'];
            $paid = (float) $fee['amount_paid'];
            $stream .= self::text(48, $rowY, $pupil, 8, 'F1', [0.12, 0.22, 0.33]);
            $stream .= self::text(230, $rowY, $term, 8, 'F1', [0.22, 0.32, 0.42]);
            $stream .= self::text(327, $rowY, number_format($due, 0), 8, 'F1', [0.22, 0.32, 0.42]);
            $stream .= self::text(401, $rowY, number_format($paid, 0), 8, 'F1', [0.22, 0.32, 0.42]);
            $stream .= self::text(474, $rowY, number_format($due - $paid, 0), 8, 'F1', [0.22, 0.32, 0.42]);
            $stream .= self::text(540, $rowY, self::fitText((string) $fee['status'], 12), 7, 'F2', [0.10, 0.35, 0.58]);
            $stream .= self::line(42, $rowY - 7, 570, $rowY - 7, [0.90, 0.94, 0.97], 0.4);
        }

        $stream .= self::line(42, 58, 570, 58, [0.82, 0.88, 0.94], 0.7);
        $stream .= self::text(42, 39, 'Little Steps Nursery Management · Payment report', 8, 'F1', [0.34, 0.45, 0.56]);
        $stream .= self::text(492, 39, 'Page ' . ($pageIndex + 1) . ' / ' . $pageCount, 8, 'F1', [0.34, 0.45, 0.56]);

        return $stream;
    }

    private static function summaryCard(float $x, float $y, string $label, string $value, array $accent): string
    {
        $stream = self::rectangle($x, $y, 172, 48, [0.97, 0.985, 1.00]);
        $stream .= self::rectangle($x, $y + 45, 172, 3, $accent);
        $stream .= self::text($x + 10, $y + 31, $label, 6, 'F2', [0.37, 0.47, 0.57]);
        $stream .= self::text($x + 10, $y + 12, $value, 12, 'F2', [0.08, 0.22, 0.38]);
        return $stream;
    }

    private static function fitText(string $value, int $width): string
    {
        $singleLine = preg_replace('/[\r\n\t]+/u', ' ', trim($value));
        if ($singleLine === null) {
            throw new RuntimeException('Report text could not be formatted.');
        }
        return mb_strimwidth($singleLine, 0, $width, '...', 'UTF-8');
    }

    private static function text(float $x, float $y, string $value, int $size, string $font, array $color): string
    {
        $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT', $value);
        if ($encoded === false) {
            throw new RuntimeException('Report text could not be encoded for PDF output.');
        }
        $escaped = str_replace(
            ['\\', '(', ')', "\r", "\n", "\t"],
            ['\\\\', '\\(', '\\)', '\\r', '\\n', '\\t'],
            $encoded
        );
        return sprintf(
            "BT /%s %d Tf %.3F %.3F %.3F rg 1 0 0 1 %.2F %.2F Tm (%s) Tj ET\n",
            $font,
            $size,
            $color[0],
            $color[1],
            $color[2],
            $x,
            $y,
            $escaped
        );
    }

    private static function rectangle(float $x, float $y, float $width, float $height, array $color): string
    {
        return sprintf(
            "q %.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f Q\n",
            $color[0],
            $color[1],
            $color[2],
            $x,
            $y,
            $width,
            $height
        );
    }

    private static function line(float $x1, float $y1, float $x2, float $y2, array $color, float $width): string
    {
        return sprintf(
            "q %.3F %.3F %.3F RG %.2F w %.2F %.2F m %.2F %.2F l S Q\n",
            $color[0],
            $color[1],
            $color[2],
            $width,
            $x1,
            $y1,
            $x2,
            $y2
        );
    }

    private static function buildDocument(array $pageStreams): string
    {
        $pageIds = [];
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];

        foreach ($pageStreams as $stream) {
            $pageId = count($objects) + 1;
            $contentId = $pageId + 1;
            $pageIds[] = $pageId . ' 0 R';
            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ' . $contentId . ' 0 R >>';
            $objects[] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "endstream";
        }
        $objects[1] = '<< /Type /Pages /Kids [' . implode(' ', $pageIds) . '] /Count ' . count($pageStreams) . ' >>';

        $document = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($document);
            $document .= ($index + 1) . " 0 obj\n" . $object . "\nendobj\n";
        }
        $crossReferenceOffset = strlen($document);
        $document .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $document .= sprintf("%010d 00000 n \n", $offset);
        }
        $document .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $document .= "startxref\n" . $crossReferenceOffset . "\n%%EOF";
        return $document;
    }
}
