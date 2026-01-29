<?php

namespace App\Helpers;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class Zatca
{
    public static function generateQRCode($sellerName, $vatNumber, $invoiceDate, $totalWithVat, $vatAmount)
    {
        // توليد TLV
        $elements = [
            self::encodeTLV(1, $sellerName),
            self::encodeTLV(2, $vatNumber),
            self::encodeTLV(3, $invoiceDate),
            self::encodeTLV(4, $totalWithVat),
            self::encodeTLV(5, $vatAmount),
        ];

        $tlvString = implode('', $elements);

        // إنشاء QR من TLV
        $qrCode = QrCode::create($tlvString)
            ->setSize(300)
            ->setMargin(10);

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // إرجاع الصورة بصيغة Base64
        return base64_encode($result->getString());
    }

    private static function encodeTLV($tag, $value)
    {
        $length = strlen($value);
        return chr($tag) . chr($length) . $value;
    }
}
