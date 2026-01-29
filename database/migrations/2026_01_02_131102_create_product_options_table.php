<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_options', function (Blueprint $table) {
            $table->id();

            // ربط الخيار بالمنتج
            $table->unsignedBigInteger('product_id');

            // اسم الخيار (مثل: كبير – صغير – طويل – عرض)
            $table->string('name');

            // السعر الخاص بهذا الخيار
            $table->decimal('price', 10, 2);

            $table->timestamps();

            // مفتاح أجنبي
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_options');
    }
};
