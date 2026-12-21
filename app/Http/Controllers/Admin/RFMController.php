<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerRfmScore;
use App\Services\RFMAnalysisService;
use Illuminate\Http\Request;

class RFMController extends Controller
{
    // تشغيل تحليل RFM
    public function analyze(RFMAnalysisService $service)
    {
        $result = $service->analyze();

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }


    // عرض نتائج التحليل
    public function index(Request $request)
    {
        $scores = CustomerRfmScore::with('user:id,name,email')
            ->when($request->segment, function ($query, $segment) {
                $query->where('segment', $segment);
            })
            // rfm_score مخزن كنص، فبنرتب بمجموع الدرجات كرقم
            ->orderByRaw('r_score + f_score + m_score DESC')
            ->paginate(15);

        // إحصائيات شرائح العملاء
        $segments = CustomerRfmScore::query()
            ->selectRaw('segment, COUNT(*) as total')
            ->groupBy('segment')
            ->pluck('total', 'segment');

        return response()->json([
            'success' => true,

            'statistics' => [
                'total_customers' => CustomerRfmScore::count(),

                'champions' => CustomerRfmScore::where(
                    'segment',
                    'Champions'
                )->count(),

                'at_risk' => CustomerRfmScore::where(
                    'segment',
                    'At Risk'
                )->count(),

                'lost' => CustomerRfmScore::where(
                    'segment',
                    'Lost Customers'
                )->count(),

                'segments' => $segments,
            ],

            'customers' => $scores,
        ]);
    }
}
