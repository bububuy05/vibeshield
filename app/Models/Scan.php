<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    protected $table = 'scans';

    protected $fillable = [
        'target_url',
        'host',
        'score',
        'risk_level',
        'status',
        'findings',
        'scanned_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'findings' => 'array',
            'scanned_at' => 'datetime',
        ];
    }

    public function riskBadgeClass(): string
    {
        return match (strtolower($this->risk_level ?? '')) {
            'risiko rendah', 'rendah', 'aman' => 'badge-low',
            'risiko tinggi', 'tinggi', 'kritis' => 'badge-high',
            default => 'badge-medium',
        };
    }

    public function scoreToneClass(): string
    {
        $score = (int) ($this->score ?? 0);

        if ($score >= 80) {
            return 'tone-good';
        }

        if ($score >= 60) {
            return 'tone-warn';
        }

        return 'tone-risk';
    }
}
