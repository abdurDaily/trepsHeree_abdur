<?php

namespace App\Models\Applicant;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
     protected $fillable = [
        'given_name',
        'surname',
        'phone_1',
        'phone_2',
        'email',
        'address',
        'visa_type',
    ];
}
