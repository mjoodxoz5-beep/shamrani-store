<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل المايغريشن.
     */
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();

            // رقم المستخدم (العميل)
            $table->unsignedBigInteger('user_id');

            // رقم المنتج
            $table->unsignedBigInteger('product_id');

            // الكمية
            $table->integer('qty');

            $table->timestamps();

            // علاقات (اختياري الآن، لكنها صحيحة)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * عكس المايغريشن.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
