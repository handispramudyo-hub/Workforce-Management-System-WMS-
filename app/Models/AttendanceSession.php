<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id', 'date',
        'check_in_start', 'check_in_end',
        'check_out_start', 'check_out_end',
        'is_active', 'created_by', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_start' => 'datetime:H:i',
        'check_in_end' => 'datetime:H:i',
        'check_out_start' => 'datetime:H:i',
        'check_out_end' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where(fn($q) => $q->where('branch_id', $branchId)->orWhereNull('branch_id'));
    }

    public function scopeForToday($query)
    {
        return $query->where('date', today());
    }

    public function isCheckInOpen()
    {
        if (!$this->is_active) return false;
        $now = now()->format('H:i');
        return $now >= $this->check_in_start->format('H:i') && $now <= $this->check_in_end->format('H:i');
    }

    public function isCheckOutOpen()
    {
        if (!$this->is_active) return false;
        $now = now()->format('H:i');
        return $now >= $this->check_out_start->format('H:i') && $now <= $this->check_out_end->format('H:i');
    }
}
