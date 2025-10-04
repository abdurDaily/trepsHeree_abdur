<?php

namespace App\Models\Visa;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country\Country;

class VisaProcessing extends Model
{
    use HasFactory;

    protected $table = 'visa_processings';

    protected $fillable = [
        'country_id',
        'title',
        'slug',
        'visa_type',
        'validity',
        'stay_duration',
        'processing_time',
        'fee',
        'service_charge',
        'total_cost',
        'requirements',
        'procedure',
        'eligibility',
        'document_checklist',
        'processing_steps',
        'overview',
        'benefits',
        'notes',
        'faqs',
        'embassy_fee_included',
        'extension_available',
        'support_contact',
        'apply_link',
        'status',
        'featured',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'featured_img',
        'additional_img',
    ];

    /**
     * Auto-cast JSON fields to array
     */
    protected $casts = [
        'visa_type' => 'array',
        'procedure' => 'array',
        'eligibility' => 'array',
        'document_checklist' => 'array',
        'processing_steps' => 'array',
        'faqs' => 'array',
        'additional_img' => 'array',
    ];

    /**
     * Relation to Country
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
