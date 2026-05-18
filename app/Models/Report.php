<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_no', 'day', 'date', 'work_description', 'problem',
        'department', 'status', 'note'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public static function generateReportNo($department)
    {
        $prefix = $department === 'Staff IT' ? 'STF' : 'ASM';
        $date = now()->format('Ymd');
        $last = self::whereDate('created_at', today())->count();
        $sequence = str_pad($last + 1, 3, '0', STR_PAD_LEFT);
        
        return "{$prefix}/{$date}/{$sequence}";
    }
}