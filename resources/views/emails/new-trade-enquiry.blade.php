<!doctype html><html><body style="font-family:Arial,sans-serif;color:#222;line-height:1.6">
<h1 style="color:#d97700">New Jafro trade enquiry</h1>
<p><strong>Contact:</strong> {{ $enquiry->contact_name }}</p>
<p><strong>Company:</strong> {{ $enquiry->company_name ?: 'Not supplied' }}</p>
<p><strong>Email:</strong> {{ $enquiry->email }}</p>
<p><strong>Phone:</strong> {{ $enquiry->phone ?: 'Not supplied' }}</p>
<p><strong>Business type:</strong> {{ ucfirst($enquiry->business_type) }}</p>
<p><strong>Country:</strong> {{ $enquiry->country ?: 'Not supplied' }}</p>
<p><strong>Products:</strong> {{ $enquiry->products ?: 'Not supplied' }}</p>
<p><strong>Expected volume:</strong> {{ $enquiry->expected_volume ?: 'Not supplied' }}</p>
<p><strong>Message:</strong><br>{{ $enquiry->message }}</p>
<p>Sign in to the Jafro administration area to review and update its status.</p>
</body></html>
