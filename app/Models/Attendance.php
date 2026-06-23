<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'shift_id', 'user_id', 'branch_id',
        'check_in', 'check_in_latitude', 'check_in_longitude', 'check_in_distance_meters',
        'check_out', 'check_out_latitude', 'check_out_longitude',
        'status', 'late_minutes', 'early_leave_minutes', 'overtime_minutes', 'notes',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'check_in_latitude' => 'decimal:8',
        'check_in_longitude' => 'decimal:8',
        'check_out_latitude' => 'decimal:8',
        'check_out_longitude' => 'decimal:8',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function getWorkDurationMinutesAttribute()
    {
        if (!$this->check_in || !$this->check_out) return 0;
        return $this->check_in->diffInMinutes($this->check_out);
    }

    public function scopeInMonth($query, $month, $year)
    {
        return $query->whereMonth('check_in', $month)
            ->whereYear('check_in', $year);
    }

    public function scopeOfBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }
}
