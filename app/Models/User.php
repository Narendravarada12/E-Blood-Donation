<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'blood_group',
        'city', 'state', 'age', 'last_donation_date', 'is_active', 'is_available',
        'is_premium', 'premium_until', 'blood_credits', 'is_verified',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at'  => 'datetime',
        'password'           => 'hashed',
        'last_donation_date' => 'date',
        'is_active'          => 'boolean',
        'is_available'       => 'boolean',
        'is_premium'         => 'boolean',
        'is_verified'        => 'boolean',
        'premium_until'      => 'datetime',
        'blood_credits'      => 'integer',
    ];

    // ── Relationships ─────────────────────────────────────────
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class);
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badges')->withTimestamps();
    }

    // ── Helpers ───────────────────────────────────────────────
    public function donationCount(): int
    {
        return $this->donations()->where('status', 'completed')->count();
    }

    public function isEligibleToDonate(): bool
    {
        if (!$this->last_donation_date) return true;
        return $this->last_donation_date->diffInDays(now()) >= 90;
    }

    public function eligibilityMessage(): string
    {
        if ($this->isEligibleToDonate()) return 'Eligible to donate';
        $days = 90 - $this->last_donation_date->diffInDays(now());
        return "Eligible in {$days} day(s)";
    }

    public function isPremium(): bool
    {
        return $this->is_premium && $this->premium_until && $this->premium_until->isFuture();
    }

    public function awardBadges(): void
    {
        $count = $this->donationCount();
        $map   = [1 => 'First Donation', 3 => 'Bronze Donor', 5 => 'Silver Donor', 10 => 'Gold Donor'];

        foreach ($map as $threshold => $name) {
            if ($count >= $threshold) {
                $badge = Badge::where('name', $name)->first();
                if ($badge && !$this->badges()->where('badge_id', $badge->id)->exists()) {
                    $this->badges()->attach($badge->id);
                }
            }
        }
    }
}
