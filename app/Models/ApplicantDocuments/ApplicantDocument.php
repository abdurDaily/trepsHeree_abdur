<?php

namespace App\Models\ApplicantDocuments;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicantDocument extends Model
{
    use HasFactory;

    protected $table = 'applicant_documents'; 
    protected $fillable = [
        'user_id',
        'passport_scanned_copy',
        'bank_statement',
        'bank_solvency_certificate',
        'hotel_booking_copy',
        'air_ticket_booking_copy',
        'previous_visa_copy',
        'marriage_certificate',
    ];

    /**
     * Each document belongs to a single user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
