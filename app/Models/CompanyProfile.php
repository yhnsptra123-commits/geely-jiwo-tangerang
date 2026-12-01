<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'description',
        'sales_name',
        'sales_title',
        'sales_message',
        'whatsapp',
        'address',
    ];
}