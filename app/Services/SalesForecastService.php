<?php

namespace App\Services;

use App\Models\Order;

class SalesForecastService
{
    public function forecast()
    {
        // مبيعات الشهور الكاملة فقط، مرتبة من الأقدم للأحدث
        $sales = Order::where('status', 'مقبول')
            ->where('created_at', '<', now()->startOfMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total')
            ->map(fn($v) => (float) $v)
            ->values();

        if ($sales->count() < 3) {
            return ['message' => 'Need at least 3 full months of data'];
        }

        // 1. متوسط مرجّح لآخر 3 شهور (الأحدث وزنه أكبر)
        $last3 = $sales->slice(-3)->values();
        $weighted = ($last3[0] * 1 + $last3[1] * 2 + $last3[2] * 3) / 6;

        // 2. متوسط معدل النمو الشهري
        $growth = []; // [0.2, 0.6, -0.4, 0.5]
        for ($i = 1; $i < $sales->count(); $i++) {
            if ($sales[$i - 1] > 0) {
                $growth[] = ($sales[$i] - $sales[$i - 1]) / $sales[$i - 1];
            }
        } // 0.4
        $avgGrowth = count($growth) ? array_sum($growth) / count($growth) : 0;
        $avgGrowth = max(-0.5, min(0.5, $avgGrowth)); 
        $growthForecast = $sales->last() * (1 + $avgGrowth);

        // 3. التوقع النهائي = متوسط الطريقتين
        return [
            'weighted_average' => round($weighted, 2),  // يعرض التوقع الناتج عن المتوسط الموزون للمبيعات السابقة
            'growth_based'     => round($growthForecast, 2), // يعرض التوقع الناتج عن تطبيق معدل نمو المبيعات على المبيعات السابقة
            'forecast'         => round(($weighted + $growthForecast) / 2, 2), // لتوقع النهائي، ويحسب متوسط الطريقتين السابقتين
            'avg_growth_rate'  => round($avgGrowth * 100, 1) . '%', //يعرض متوسط نسبة نمو المبيعات
        ];
    }
}
