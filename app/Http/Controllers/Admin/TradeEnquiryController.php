<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradeEnquiry;
use Illuminate\Http\Request;

class TradeEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = TradeEnquiry::latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        return view('admin.enquiries.index', ['enquiries' => $query->paginate(20), 'selectedStatus' => $request->status]);
    }

    public function show(TradeEnquiry $enquiry)
    {
        if ($enquiry->status === 'new') $enquiry->update(['status' => 'reviewing']);
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, TradeEnquiry $enquiry)
    {
        $data = $request->validate(['status' => ['required', 'in:new,reviewing,contacted,qualified,closed']]);
        $enquiry->update($data);
        return back()->with('success', 'Enquiry status updated.');
    }
}
