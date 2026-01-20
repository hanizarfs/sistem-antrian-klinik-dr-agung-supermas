<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_queue_active' => 'boolean',
        'auto_calculate_quota' => 'boolean',
        'extra_settings' => 'array',
    ];

    /**
     * Ambil pengaturan aktif, jika belum ada return default
     */
    public static function getActiveSettings()
    {
        $setting = self::first();

        if (!$setting) {
            return (object)[
                'initial_patient_duration' => 10,
                'initial_patient_count' => 3,
                'break_time' => 0,
                'is_queue_active' => true,
                'auto_calculate_quota' => true,
                'extra_settings' => [],
            ];
        }

        return $setting;
    }
}
