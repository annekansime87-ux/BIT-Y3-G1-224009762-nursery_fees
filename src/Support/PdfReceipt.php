<?php
namespace App\Support;

use RuntimeException;

final class PdfReceipt
{
    public static function create(array $fee): string
    {
        $generatedAt = date('F j, Y g:i A');
        $feeId = (int) $fee['fee_id'];
        $amountDue = (float) $fee['amount_due'];
        $amountPaid = (float) $fee['amount_paid'];
        $balance = $amountDue - $amountPaid;

        $stream = self::rectangle(0, 650, 612, 142, [0.04, 0.18, 0.38]);
        $stream .= self::text(48, 754, 'LITTLE STEPS NURSERY', 11, 'F2', [0.70, 0.85, 1.00]);
        $stream .= self::text(48, 716, 'Fee payment receipt', 25, 'F2', [1.00, 1.00, 1.00]);
        $stream .= self::text(48, 691, 'Official record of a payment received for nursery fees', 10, 'F1', [0.85, 0.92, 0.99]);
        $stream .= self::text(430, 746, 'RECEIPT NO.', 8, 'F2', [0.70, 0.85, 1.00]);
        $stream .= self::text(430, 727, 'LS-' . $feeId, 14, 'F2', [1.00, 1.00, 1.00]);

        $stream .= self::text(48, 620, 'ISSUED ON', 8, 'F2', [0.36, 0.48, 0.60]);
        $stream .= self::text(48, 601, $generatedAt, 10, 'F1', [0.10, 0.20, 0.30]);
        $stream .= self::text(430, 620, 'FEE TERM', 8, 'F2', [0.36, 0.48, 0.60]);
        $stream .= self::text(430, 601, (string) $fee['term'], 10, 'F1', [0.10, 0.20, 0.30]);

        $stream .= self::text(48, 565, 'PUPIL', 8, 'F2', [0.36, 0.48, 0.60]);
        $stream .= self::wrappedText(48, 544, (string) $fee['pupil_name'], 34, 13, 'F2', [0.08, 0.20, 0.34]);
        $stream .= self::text(48, 510, 'CLASS', 8, 'F2', [0.36, 0.48, 0.60]);
        $stream .= self::wrappedText(48, 491, (string) $fee['class_name'], 34, 10, 'F1', [0.20, 0.31, 0.42]);

        $stream .= self::text(330, 565, 'PARENT / GUARDIAN', 8, 'F2', [0.36, 0.48, 0.60]);
        $stream .= self::wrappedText(330, 544, (string) $fee['parent_name'], 34, 13, 'F2', [0.08, 0.20, 0.34]);
        $stream .= self::wrappedText(330, 520, (string) $fee['parent_phone'], 34, 9, 'F1', [0.20, 0.31, 0.42]);
        $stream .= self::wrappedText(330, 505, (string) $fee['parent_email'], 34, 9, 'F1', [0.20, 0.31, 0.42]);

        $stream .= self::line(48, 472, 564, 472, [0.84, 0.89, 0.94], 1);
        $stream .= self::text(48, 450, 'PAYMENT SUMMARY', 9, 'F2', [0.08, 0.23, 0.40]);
        $stream .= self::text(48, 420, 'Amount due', 10, 'F1', [0.28, 0.38, 0.48]);
        $stream .= self::text(450, 420, number_format($amountDue, 0), 10, 'F2', [0.10, 0.20, 0.30]);
        $stream .= self::line(48, 407, 564, 407, [0.91, 0.94, 0.97], 0.7);
        $stream .= self::text(48, 385, 'Term', 10, 'F1', [0.28, 0.38, 0.48]);
        $stream .= self::wrappedText(330, 385, (string) $fee['term'], 34, 10, 'F1', [0.10, 0.20, 0.30]);

        $stream .= self::rectangle(48, 282, 516, 76, [0.91, 0.96, 1.00]);
        $stream .= self::text(68, 332, 'AMOUNT RECEIVED', 8, 'F2', [0.12, 0.39, 0.63]);
        $stream .= self::text(68, 302, number_format($amountPaid, 0), 22, 'F2', [0.06, 0.30, 0.56]);
        $stream .= self::text(432, 317, (string) $fee['status'], 10, 'F2', [0.06, 0.30, 0.56]);

        $stream .= self::text(48, 254, 'Remaining balance', 10, 'F1', [0.28, 0.38, 0.48]);
        $stream .= self::text(450, 254, number_format($balance, 0), 10, 'F2', [0.10, 0.20, 0.30]);
        $stream .= self::line(48, 232, 564, 232, [0.84, 0.89, 0.94], 1);
        $stream .= self::text(48, 202, 'This receipt confirms the amount currently recorded as paid for this pupil and term.', 9, 'F1', [0.28, 0.38, 0.48]);
        $stream .= self::text(48, 180, 'Please keep this document for your records.', 9, 'F1', [0.28, 0.38, 0.48]);
        $stream .= self::rectangle(0, 0, 612, 52, [0.04, 0.18, 0.38]);
        $stream .= self::text(48, 21, 'Little Steps Nursery Management', 9, 'F2', [1.00, 1.00, 1.00]);
        $stream .= self::text(430, 21, 'Receipt LS-' . $feeId, 9, 'F1', [0.82, 0.90, 0.98]);

        return self::buildDocument($stream);
    }

    private static function text(
        float $x,
        float $y,
        string $value,
        int $size,
        string $font,
        array $color
    ): string {
        $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT', $value);
        if ($encoded === false) {
            throw new RuntimeException('Receipt text could not be encoded for PDF output.');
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

    private static function wrappedText(
        float $x,
        float $y,
        string $value,
        int $lineLength,
        int $size,
        string $font,
        array $color
    ): string {
        $lines = explode("\n", wordwrap($value, $lineLength, "\n", true));
        $output = '';
        foreach (array_slice($lines, 0, 2) as $index => $line) {
            $output .= self::text($x, $y - ($index * ($size + 3)), $line, $size, $font, $color);
        }
        return $output;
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

    private static function buildDocument(string $stream): string
    {
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "endstream",
        ];

        $document = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($document);
            $document .= ($index + 1) . " 0 obj\n" . $object . "\nendobj\n";
        }

        $crossReferenceOffset = strlen($document);
        $document .= "xref\n0 " . (count($objects) + 1) . "\n";
        $document .= "0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $document .= sprintf("%010d 00000 n \n", $offset);
        }
        $document .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $document .= "startxref\n" . $crossReferenceOffset . "\n%%EOF";

        return $document;
    }
}
