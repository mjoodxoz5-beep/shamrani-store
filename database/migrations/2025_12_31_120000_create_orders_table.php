<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // المستخدم (اختياري)
            $table->unsignedBigInteger('user_id')->nullable();

            // بيانات العميل
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('city');
            $table->string('address');
            $table->text('notes')->nullable();

            // طريقة الدفع
            $table->string('payment_method');

            // المبالغ
            $table->decimal('subtotal', 10, 2);
            $table->decimal('vat', 10, 2);
            $table->decimal('total', 10, 2);

            // الباركود
            $table->longText('qr_code')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
