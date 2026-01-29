<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // تنظيف أسماء الأعمدة من أي مسافات أو ترميز غريب
        $row = array_change_key_case(array_combine(
            array_map(fn($key) => trim($key), array_keys($row)),
            array_values($row)
        ), CASE_LOWER);

        // تجاهل الصفوف الفارغة
        if (!isset($row['part_number']) || trim($row['part_number']) === '') {
            return null;
        }

        return new Product([
            'part_number' => trim($row['part_number']),
            'name_ar'     => isset($row['name_ar']) ? trim($row['name_ar']) : '',
            'name_en'     => isset($row['name_en']) ? trim($row['name_en']) : '',
            'price'       => isset($row['price']) ? floatval($row['price']) : 0,
            'image'       => isset($row['image']) ? trim($row['image']) : '',
        ]);
    }
}
