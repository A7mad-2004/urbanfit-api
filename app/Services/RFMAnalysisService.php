<?php

namespace App\Services;

use App\Models\Order;
use App\Models\CustomerRfmScore;
use Carbon\Carbon;

class RFMAnalysisService
{
    public function analyze()
    {
        // 1. تاريخ اليوم
        $today = Carbon::now();

        // 2. جلب الطلبات المكتملة وتجميعها حسب العميل
        $customers = Order::where('status', 'completed')
            ->selectRaw('
                user_id,
                MAX(created_at) as last_order,
                COUNT(*) as frequency,
                SUM(total_amount) as monetary
            ')
            ->groupBy('user_id')
            ->get();

        // إذا لم توجد طلبات
        if ($customers->isEmpty()) {
            return "No completed orders found";
        }

        // 3. حساب بيانات كل عميل
        foreach ($customers as $customer) {

            // عدد الأيام منذ آخر طلب
            $customer->recency = (int) Carbon::parse(
                $customer->last_order
            )->diffInDays($today);

            // عدد الطلبات
            $customer->frequency = (int) $customer->frequency;

            // إجمالي المشتريات
            $customer->monetary = (float) $customer->monetary;
        }


        // 4. ترتيب قيم Recency
        $recencyValues = $customers->pluck('recency')->sort()->values();

        // ترتيب قيم Frequency
        $frequencyValues = $customers->pluck('frequency')->sort()->values();

        // ترتيب قيم Monetary
        $monetaryValues = $customers->pluck('monetary')->sort()->values();


        // 5. حساب الدرجات لكل عميل
        foreach ($customers as $customer) {

            $customer->r_score = $this->calculateScore(
                $customer->recency,
                $recencyValues,
                true
            );

            $customer->f_score = $this->calculateScore(
                $customer->frequency,
                $frequencyValues,
                false
            );

            $customer->m_score = $this->calculateScore(
                $customer->monetary,
                $monetaryValues,
                false
            );


            // 6. حساب مجموع الدرجات
            $totalScore = $customer->r_score
                + $customer->f_score
                + $customer->m_score;


            // 7. تحديد نوع العميل
            $segment = $this->getSegment(
                $customer->r_score,
                $customer->f_score,
                $customer->m_score
            );


            // 8. حفظ النتائج في قاعدة البيانات
            CustomerRfmScore::updateOrCreate(

                ['user_id' => $customer->user_id],

                [
                    'recency' => $customer->recency,
                    'frequency' => $customer->frequency,
                    'monetary' => $customer->monetary,

                    'r_score' => $customer->r_score,
                    'f_score' => $customer->f_score,
                    'm_score' => $customer->m_score,

                    'rfm_score' => $totalScore,

                    'segment' => $segment,

                    'analyzed_at' => $today,
                ]
            );

        }


        return [
            'message' => 'Analysis completed successfully',
            'total_customers' => $customers->count()
        ];
    }


    // دالة حساب الدرجة
    private function calculateScore($value, $allValues, $lowerIsBetter)
    {
        $total = $allValues->count(); // = 10

        // حساب عدد القيم الأقل من أو تساوي قيمة العميل
        $rank = 0;

        foreach ($allValues as $item) {

            if ($item <= $value) {
                $rank++;
            }

        }

        // تحويل الترتيب إلى درجة من 1 إلى 5
        $score = ceil(($rank / $total) * 5);

        // التأكد أن الدرجة بين 1 و 5
        $score = max(1, min(5, $score));

        // في Recency الأقل أفضل
        if ($lowerIsBetter) {
            $score = 6 - $score;
        }

        return $score;
    }


    // دالة تحديد نوع العميل
    private function getSegment($r, $f, $m)
    {
        if ($r >= 4 && $f >= 4 && $m >= 4) {
            return 'Champions';
        }

        if ($r >= 3 && $f >= 4) {
            return 'Loyal Customers';
        }

        if ($r >= 4 && $f >= 2) {
            return 'Potential Loyalists';
        }

        if ($r <= 2 && $f >= 3) {
            return 'At Risk';
        }

        if ($r <= 2 && $f <= 2) {
            return 'Lost Customers';
        }

        return 'Regular Customers';
    }

}
