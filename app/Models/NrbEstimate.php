<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NrbEstimate extends Model {
    protected $fillable = [
        'country_id',
        'estimate_display',
        'is_highlighted',
        'coordinates',
    ];

    protected $casts = [
        'is_highlighted' => 'boolean',
        'coordinates' => 'array',
    ];

    public function country() {
        return $this->belongsTo(Country::class);
    }
}
