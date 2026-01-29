<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Product;

class ImageMigrationController extends Controller
{
    public function migrate()
    {
        $apiKey = env('IMGBB_API_KEY');

        if (!$apiKey) {
            return "❌ مفتاح IMGBB_API_KEY غير موجود في ملف .env";
        }

        $products = Product::where('image', 'like', '%imgur.com%')->get();
        $log = [];

        foreach ($products as $product) {
            $oldUrl = trim($product->image);

            try {
                $imageData = base64_encode(file_get_contents($oldUrl));

                $response = Http::asForm()->post("https://api.imgbb.com/1/upload", [
                    'key' => $apiKey,
                    'image' => $imageData,
                ]);

                if ($response->successful()) {
                    $newUrl = $response->json()['data']['url'];
                    $product->image = $newUrl;
                    $product->save();
                    $log[] = "✅ [ID {$product->id}] تم التحديث: $newUrl";
                } else {
                    $log[] = "❌ [ID {$product->id}] فشل رفع الصورة: " . $response->body();
                }
            } catch (\Exception $e) {
                $log[] = "❌ [ID {$product->id}] خطأ: " . $e->getMessage();
            }
        }

        return implode("<br>", $log);
    }
}
