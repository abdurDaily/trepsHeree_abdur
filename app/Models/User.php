<?php

namespace App\Models;

use App\Models\applicantDocuments\ApplicantDocument;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Spatie trait for roles & permissions
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // <-- Added HasRoles trait

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'applicant_surname',
        'applicant_phone',
        'applicant_phone_alter',
        'applicant_address',
        'remark',
        'profile_image', // added
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Optional: Add helper methods for your application
     */

    // Check if user is active
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // Example: Check if user can manage tour packages
    public function canManageTours(): bool
    {
        return $this->hasRole(['admin', 'manager']) || $this->can('create tour package');
    }

    // Example: Check if user can manage visa applications
    public function canManageVisa(): bool
    {
        return $this->hasRole(['admin', 'manager']) || $this->can('create visa application');
    }

    // Example: Check if user can manage blog posts
    public function canManageBlog(): bool
    {
        return $this->hasRole(['admin', 'manager', 'editor']) || $this->can('create blog');
    }

    //* PASSPORT DOCUMENTS 
    public function visaDocuments()
    {
        return $this->hasMany(ApplicantDocument::class);
    }
}
