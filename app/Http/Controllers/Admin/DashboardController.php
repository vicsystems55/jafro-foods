<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TradeEnquiry;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'activeProducts' => Product::where('is_active', true)->count(),
            'newEnquiries' => TradeEnquiry::where('status', 'new')->count(),
            'totalEnquiries' => TradeEnquiry::count(),
            'recentEnquiries' => TradeEnquiry::latest()->take(6)->get(),
        ]);
    }
}
