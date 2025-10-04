<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterInfo extends Model
{
    protected $fillable = [
        'logo',
        'logo_width',
        'our_company',
        'short_description',
        'services',
        'stay_updated_description',
        'emails',
        'contact_numbers',
        'location',
        'whatsapp_number',
        'whatsapp_message',
    ];

    protected $casts = [
        'services' => 'array',
        'emails' => 'array',
        'contact_numbers' => 'array',
        'our_company' => 'array',
    ];
}
