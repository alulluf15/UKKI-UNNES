<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public const DEPARTMENTS = [
        'PH',
        'Biro DNA',
        'Biro MIO',
        'Biro Trainning',
        'Kaderisasi',
        'Pembinaan',
        'Mentoring',
        'Kemuslimahan',
        'Syiar',
        'PU',
        'KASTRAT',
        'KOMINFO',
        'EKRAF',
    ];

    protected $fillable = [
        'title',
        'poster_path',
        'broadcast',
        'scheduled_at',
        'location',
        'department',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }
}
