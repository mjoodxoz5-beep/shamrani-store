<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyCodeMail;

class CustomerAuthController extends Controller
{
    // إرسال كود للعميل الموجود
    public function sendCode(Request $request)
    {
        $request->validate([
            'phone' => 'required'
        ]);

        // البحث عن العميل
        $customer = Customer::where('phone', $request->phone)->first();

        if (!$customer) {
            return back()->withErrors(['phone' => 'رقم الجوال غير مسجل، استخدم تسجيل دخول جديد']);
        }

        if (!$customer->email) {
            return back()->withErrors(['phone' => 'لا يوجد بريد إلكتروني مرتبط بهذا الحساب']);
        }

        // توليد كود
        $code = rand(1000, 9999);

        // حفظ الكود في السيشن
        Session::put('verify_code', $code);
        Session::put('phone', $request->phone);

        // إرسال الإيميل
        Mail::to($customer->email)->send(new VerifyCodeMail($code));

        return redirect('/verify-code')->with('message', 'تم إرسال رمز التحقق إلى بريدك الإلكتروني');
    }

    // إرسال كود للعميل الجديد
    public function sendCodeNew(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'email' => 'required|email'
        ]);

        // تحقق إذا رقم الجوال موجود مسبقًا
        $existing = Customer::where('phone', $request->phone)->first();

        if ($existing) {
            return back()->withErrors(['phone' => 'رقم الجوال مسجل بالفعل. استخدم تسجيل الدخول.']);
        }

        // إنشاء عميل جديد
        $customer = Customer::create([
            'phone' => $request->phone,
            'email' => $request->email,
            'verified' => 0
        ]);

        // توليد كود
        $code = rand(1000, 9999);

        // حفظ الكود في السيشن
        Session::put('verify_code', $code);
        Session::put('phone', $request->phone);

        // إرسال الإيميل
        Mail::to($request->email)->send(new VerifyCodeMail($code));

        return redirect('/verify-code')->with('message', 'تم إرسال رمز التحقق إلى بريدك الإلكتروني');
    }

    // التحقق من الكود
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required'
        ]);

        if ($request->code == Session::get('verify_code')) {
            return redirect('/enter-name');
        }

        return back()->withErrors(['code' => 'الكود غير صحيح']);
    }

    // حفظ الاسم وإكمال التسجيل
    public function saveName(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $phone = Session::get('phone');

        $customer = Customer::where('phone', $phone)->first();
        $customer->name = $request->name;
        $customer->verified = 1;
        $customer->save();

        // تسجيل دخول العميل
        Session::put('customer_id', $customer->id);

        return redirect('/customer-dashboard');
    }

    // صفحة حساب العميل
    public function dashboard()
    {
        $customerId = Session::get('customer_id');

        if (!$customerId) {
            return redirect('/customer-login');
        }

        $customer = Customer::find($customerId);

        if (!$customer) {
            return redirect('/customer-login');
        }

        return view('customer.dashboard', compact('customer'));
    }

    // صفحة تعديل بيانات العميل
    public function editProfile()
    {
        $customerId = Session::get('customer_id');

        if (!$customerId) {
            return redirect('/customer-login');
        }

        $customer = Customer::find($customerId);

        return view('customer.edit-profile', compact('customer'));
    }

    // حفظ التعديلات
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'phone' => 'required'
        ]);

        $customerId = Session::get('customer_id');
        $customer = Customer::find($customerId);

        $customer->name  = $request->name;
        $customer->phone = $request->phone;
        $customer->save();

        return redirect('/customer-dashboard')->with('success', 'تم تحديث البيانات بنجاح');
    }
}
