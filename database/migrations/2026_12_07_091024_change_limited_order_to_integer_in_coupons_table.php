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
        // limited_order كان date بالغلط، وهو عدد مرات استخدام الكوبون
        // القيم القديمة كلها 0000-00-00 فبنحذف العمود وبنرجعه integer
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('limited_order');
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->integer('limited_order')->default(0)->after('discount_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('limited_order');
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->date('limited_order')->nullable()->after('discount_amount');
        });
    }
};
