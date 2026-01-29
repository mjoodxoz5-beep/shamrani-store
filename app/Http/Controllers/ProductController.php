<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductOption;

// إضافات الاستيراد
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    // عرض المنتجات
    public function index()
    {
        $products = Product::with('options')->get();
        return view('admin.products.index', compact('products'));
    }

    // صفحة إضافة منتج
    public function create()
    {
        return view('admin.products.create');
    }

    // حفظ المنتج + الخيارات
    public function store(Request $request)
    {
        // التحقق من البيانات
        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
        ]);

        // السعر المدخل = شامل الضريبة
        $priceWithVat = $request->price;

        // حساب السعر بدون ضريبة
        $priceWithoutVat = $priceWithVat / 1.15;

        // حفظ الصورة إذا موجودة
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // حفظ المنتج الأساسي
        $product = Product::create([
            'name'            => $request->name,
            'description'     => $request->description,
            'price'           => $priceWithoutVat,   // السعر بدون ضريبة
            'price_with_vat'  => $priceWithVat,      // السعر شامل الضريبة
            'image'           => $imagePath,
        ]);

        // حفظ الخيارات
        if ($request->options) {
            foreach ($request->options as $option) {
                ProductOption::create([
                    'product_id' => $product->id,
                    'name'       => $option['name'],
                    'price'      => $option['price'],
                ]);
            }
        }

        return redirect()->back()->with('success', '✔ تم إضافة المنتج بنجاح');
    }

    // صفحة عرض منتج
    public function show(Product $product)
    {
        $product->load('options');
        return view('admin.products.show', compact('product'));
    }

    // صفحة تعديل منتج
    public function edit(Product $product)
    {
        $product->load('options');
        return view('admin.products.edit', compact('product'));
    }

    // تحديث منتج + تعديل الخيارات
    public function update(Request $request, Product $product)
    {
        // التحقق من البيانات
        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
        ]);

        // السعر المدخل = شامل الضريبة
        $priceWithVat = $request->price;

        // حساب السعر بدون ضريبة
        $priceWithoutVat = $priceWithVat / 1.15;

        // تحديث الصورة إذا تم رفع صورة جديدة
        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        // تحديث بيانات المنتج الأساسية
        $product->update([
            'name'            => $request->name,
            'description'     => $request->description,
            'price'           => $priceWithoutVat,   // السعر بدون ضريبة
            'price_with_vat'  => $priceWithVat,      // السعر شامل الضريبة
            'image'           => $product->image,
        ]);

        // تحديث الخيارات القديمة
        if ($request->options_existing) {
            foreach ($request->options_existing as $id => $opt) {
                ProductOption::where('id', $id)->update([
                    'name'  => $opt['name'],
                    'price' => $opt['price'],
                ]);
            }
        }

        // حذف الخيارات المحددة
        if ($request->delete_options) {
            foreach ($request->delete_options as $deleteId) {
                ProductOption::where('id', $deleteId)->delete();
            }
        }

        // إضافة خيارات جديدة
        if ($request->options_new) {
            foreach ($request->options_new as $opt) {
                ProductOption::create([
                    'product_id' => $product->id,
                    'name'       => $opt['name'],
                    'price'      => $opt['price'],
                ]);
            }
        }

        return redirect()->back()->with('success', '✔ تم تحديث المنتج بنجاح');
    }

    // حذف منتج
    public function destroy(Product $product)
    {
        // حذف الخيارات المرتبطة
        ProductOption::where('product_id', $product->id)->delete();

        // حذف المنتج
        $product->delete();

        return redirect()->back()->with('success', '✔ تم حذف المنتج');
    }

    // ⭐ دالة استيراد ملف Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new ProductsImport, $request->file('file'));

        return back()->with('success', '✔ تم استيراد المنتجات بنجاح');
    }
}
