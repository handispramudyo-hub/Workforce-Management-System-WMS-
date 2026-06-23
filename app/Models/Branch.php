<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'address', 'latitude', 'longitude',
        'radius_meters', 'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function shiftRequirements()
    {
        return $this->hasMany(BranchShiftRequirement::class);
    }

    public function getActiveEmployeeCountAttribute()
    {
        return $this->users()->where('is_active', true)->count();
    }

    public function getTodayAttendanceCountAttribute()
    {
        return $this->attendances()
            ->whereDate('created_at', today())
            ->whereNotNull('check_in')
            ->count();
    }

    public function getTodayLateCountAttribute()
    {
        return $this->attendances()
            ->whereDate('created_at', today())
            ->where('status', 'terlambat')
            ->count();
    }

    public function getTodayAbsentCountAttribute()
    {
        $scheduledToday = $this->shifts()
            ->where('date', today())
            ->where('is_published', true)
            ->count();

        $checkedIn = $this->getTodayAttendanceCountAttribute();

        return max(0, $scheduledToday - $checkedIn);
    }
}
