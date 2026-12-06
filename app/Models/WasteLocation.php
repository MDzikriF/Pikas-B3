<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'external_id',
        'source',
        'name',
        'type',
        'type_label',
        'region',
        'kecamatan',
        'kelurahan',
        'rw',
        'rt',
        'address',
        'accepted_waste',
        'accepts_b3',
        'open_hours',
        'phone',
        'latitude',
        'longitude',
        'maps_url',
        'notes',
    ];

    protected $casts = [
        'accepts_b3' => 'boolean',
        'latitude'   => 'float',
        'longitude'  => 'float',
    ];
}
