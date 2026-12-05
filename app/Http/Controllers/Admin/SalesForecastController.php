<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesForecastService;
use Illuminate\Http\Request;

class SalesForecastController extends Controller
{
    public function index(SalesForecastService $service)
    {
        $result = $service->forecast();

        return response()->json([
            'success' => true,
            'data'    => $result,
        ]);
    }
}
