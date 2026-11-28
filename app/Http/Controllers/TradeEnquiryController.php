<?php

namespace App\Http\Controllers;

use App\Models\TradeEnquiry;
use App\Mail\NewTradeEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TradeEnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'business_type' => ['required', 'in:retailer,wholesaler,distributor,export,foodservice,other'],
            'country' => ['nullable', 'string', 'max:100'],
            'products' => ['nullable', 'string', 'max:500'],
            'expected_volume' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
            'website' => ['nullable', 'max:0'],
            'started_at' => ['required', 'integer'],
        ]);

        if (now()->timestamp - (int) $validated['started_at'] < 3) {
            return back()->withErrors(['message' => 'Please take a moment to complete the form before sending.'])->withInput();
        }

        unset($validated['website'], $validated['started_at']);

        $validated['status'] = 'new';
        $enquiry = TradeEnquiry::create($validated);

        $recipient = config('mail.trade_enquiry_to');
        if ($recipient) {
            try { Mail::to($recipient)->send(new NewTradeEnquiry($enquiry)); }
            catch (\Throwable $error) { Log::warning('Trade enquiry email could not be sent.', ['enquiry_id' => $enquiry->id, 'error' => $error->getMessage()]); }
        }

        return back()->with('success', 'Thank you. Your trade enquiry has been received and the Jafro team will follow up.');
    }
}
