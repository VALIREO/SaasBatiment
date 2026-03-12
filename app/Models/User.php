<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'current_company_id',
        'is_super_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_super_admin'    => 'boolean',
        ];
    }

    // Relations
    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_user')
            ->withPivot('role', 'is_active')
            ->withTimestamps();
    }

    public function ownedCompanies()
    {
        return $this->hasMany(Company::class, 'owner_id');
    }

    public function currentCompany()
    {
        return $this->belongsTo(Company::class, 'current_company_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'created_by');
    }

    // Helpers
    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function getRoleInCompany(int $companyId): ?string
    {
        return $this->companies()
            ->where('company_id', $companyId)
            ->first()
            ?->pivot->role;
    }

    public function isAdminOf(Company $company): bool
    {
        return in_array($this->getRoleInCompany($company->id), ['owner', 'admin']);
    }
}

