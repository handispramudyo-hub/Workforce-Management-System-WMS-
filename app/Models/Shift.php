<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'branch_id', 'date', 'start_time', 'end_time',
        'shift_type', 'is_published', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function attendance()
    {
        return $this->hasOne(Attendance::class);
    }

    public function getIsPastAttribute()
    {
        return $this->date->lt(today()) ||
            ($this->date->isToday() && $this->end_time->lt(now()));
    }

    public function getIsOngoingAttribute()
    {
        $now = now();
        $start = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->start_time->format('H:i'));
        $end = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->end_time->format('H:i'));
        return $now->between($start, $end);
    }

    public function getShiftLabelAttribute()
    {
        return $this->shift_type === 'pagi' ? 'Pagi' : ($this->shift_type === 'siang' ? 'Siang' : 'Regular');
    }

    public function getShiftBadgeAttribute()
    {
        $colors = ['pagi' => '#FFF3E0', 'siang' => '#E3F2FD', 'regular' => '#F5F5F5'];
        $texts = ['pagi' => '#E65100', 'siang' => '#1565C0', 'regular' => '#616161'];
        $type = in_array($this->shift_type, ['pagi', 'siang']) ? $this->shift_type : 'regular';
        return '<span class="badge" style="background:' . $colors[$type] . ';color:' . $texts[$type] . ';font-weight:500;">' . $this->shift_label . '</span>';
    }

    public function scopeTodayAtBranch($query, $branchId)
    {
        return $query->where('date', today())
            ->where('branch_id', $branchId)
            ->where('is_published', true);
    }

    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }
}
