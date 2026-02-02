<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkMember extends Model {
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'country_id',
        'city',
        'profession',
        'purpose',
    ];

    public function country() {
        return $this->belongsTo(Country::class);
    }
}
