<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NationalHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'name', 'is_national',
    ];

    protected $casts = [
        'date' => 'date',
        'is_national' => 'boolean',
    ];

    public static function isHoliday($date): bool
    {
        return self::where('date', $date)->exists();
    }

    public static function getDayType($date): string
    {
        if (self::isHoliday($date)) return 'holiday';
        if ($date->isWeekend()) return 'weekend';
        return 'weekday';
    }
}
