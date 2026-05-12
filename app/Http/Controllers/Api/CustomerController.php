<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'user')
            ->withCount('orders')
            ->withSum('orders', 'total_amount')
            ->get();

        return response()->json($customers);
    }

    public function show($id)
    {
        $customer = User::where('role', 'user')
            ->with('orders')
            ->withCount('orders')
            ->withSum('orders', 'total_amount')
            ->findOrFail($id);

        return response()->json($customer);
    }
}
