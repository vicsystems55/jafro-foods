<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradeEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_name', 'company_name', 'email', 'phone', 'business_type',
        'country', 'products', 'expected_volume', 'message', 'status',
    ];
}
