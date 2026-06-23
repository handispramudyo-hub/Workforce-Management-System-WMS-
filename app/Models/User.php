<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'phone',
        'role',
        'position',
        'branch_id',
        'leave_balance',
        'performance_score',
        'join_date',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'join_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function isHrd(): bool
    {
        return $this->role === 'hrd';
    }

    public function isKepalaCabang(): bool
    {
        return $this->role === 'kepala_cabang';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles);
    }

    public function today_shift()
    {
        return $this->hasOne(Shift::class)
            ->where('date', today())
            ->where('is_published', true);
    }

    public function today_attendance()
    {
        $shift = $this->today_shift;
        if (!$shift) return null;

        return $this->attendances()->where('shift_id', $shift->id)->first();
    }

    public function hasCheckedInToday(): bool
    {
        $att = $this->today_attendance();
        return $att && $att->check_in !== null;
    }

    public function hasCheckedOutToday(): bool
    {
        $att = $this->today_attendance();
        return $att && $att->check_out !== null;
    }

    public function getMonthlyLateMinutesAttribute()
    {
        return $this->attendances()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('late_minutes');
    }

    public function getMonthlyAlphaCountAttribute()
    {
        return $this->attendances()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'alpha')
            ->count();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeWithRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isHrd()) {
            return $query;
        }
        return $query->where('branch_id', $user->branch_id);
    }
}
