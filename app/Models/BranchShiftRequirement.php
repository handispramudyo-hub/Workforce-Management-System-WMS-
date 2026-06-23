<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchShiftRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id', 'day_type', 'shift_name',
        'start_time', 'end_time', 'min_kasir', 'min_dapur', 'min_total',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
