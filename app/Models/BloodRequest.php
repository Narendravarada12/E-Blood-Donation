<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'blood_group', 'units_required', 'hospital_name',
        'hospital_address', 'city', 'state', 'urgency_level',
        'patient_name', 'contact_number', 'notes', 'status',
        'is_boosted', 'boosted_until',
    ];

    protected $casts = [
        'is_boosted'    => 'boolean',
        'boosted_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function unitsFulfilled(): int
    {
        return $this->donations()->where('status', 'completed')->sum('units');
    }

    public function urgencyColor(): string
    {
        return match ($this->urgency_level) {
            'critical' => 'red',
            'urgent'   => 'orange',
            default    => 'green',
        };
    }

    public function urgencyBadge(): string
    {
        return match ($this->urgency_level) {
            'critical' => 'bg-red-100 text-red-800 border border-red-300',
            'urgent'   => 'bg-orange-100 text-orange-800 border border-orange-300',
            default    => 'bg-green-100 text-green-800 border border-green-300',
        };
    }

    public function isBoosted(): bool
    {
        return $this->is_boosted && $this->boosted_until && $this->boosted_until->isFuture();
    }
}
