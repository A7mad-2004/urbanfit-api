<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class customerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = User::query()
            ->where('role', 'user')
            ->withCount('orders')
            ->withSum('orderItems', 'quantity')
            ->withSum('orders', 'total_amount')
            ->when($search, function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.Customer.index', compact('customers', 'search'));
    }

    public function show(int $id)
    {
        $customer = User::query()
            ->where('role', 'user')
            ->withCount('orders')
            ->withSum('orderItems', 'quantity')
            ->withSum('orders', 'total_amount')
            ->findOrFail($id);

        $orders = $customer->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('admin.Customer.show', compact('customer', 'orders'));
    }
}
