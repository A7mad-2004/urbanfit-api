<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// تحويل حالات الطلب من إنجليزي لعربي (نفس القيم اللي بتبعتها صفحات الأدمن)
// القيم مكتوبة هون مباشرة (مش من Order::STATUSES) عشان الـ migration يضل ثابت لو الموديل تغيّر بعدين
return new class extends Migration
{
    private const ARABIC = ['قيد_المراجعة', 'مقبول', 'مرفوض', 'مرجع', 'ملغي'];

    private const MAP = [
        'pending'   => 'قيد_المراجعة',
        'completed' => 'مقبول',
        'cancelled' => 'ملغي',
    ];

    public function up(): void
    {
        // 1. نخلي العمود نص عادي مؤقتاً عشان نقدر نحط القيم الجديدة
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 32)->default('pending')->change();
        });

        // 2. نحوّل القيم الموجودة
        foreach (self::MAP as $old => $new) {
            DB::table('orders')->where('status', $old)->update(['status' => $new]);
        }

        // أي قيمة غريبة أو فاضية بترجع قيد المراجعة عشان الأدمن يقرر فيها من جديد
        DB::table('orders')
            ->where(fn ($query) => $query->whereNull('status')->orWhereNotIn('status', self::ARABIC))
            ->update(['status' => 'قيد_المراجعة']);

        // 3. نرجع العمود enum بالقيم العربية
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', self::ARABIC)->default('قيد_المراجعة')->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 32)->default('قيد_المراجعة')->change();
        });

        // مرفوض ومرجع ما إلهم مقابل بالقيم القديمة، فبيرجعوا cancelled
        $reverse = [
            'قيد_المراجعة' => 'pending',
            'مقبول'        => 'completed',
            'مرفوض'        => 'cancelled',
            'مرجع'         => 'cancelled',
            'ملغي'         => 'cancelled',
        ];
        foreach ($reverse as $old => $new) {
            DB::table('orders')->where('status', $old)->update(['status' => $new]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending')->change();
        });
    }
};
