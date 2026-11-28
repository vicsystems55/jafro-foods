<?php

namespace App\Mail;

use App\Models\TradeEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewTradeEnquiry extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;

    public function __construct(TradeEnquiry $enquiry) { $this->enquiry = $enquiry; }

    public function build()
    {
        return $this->subject('New Jafro trade enquiry from '.$this->enquiry->contact_name)
            ->view('emails.new-trade-enquiry');
    }
}
