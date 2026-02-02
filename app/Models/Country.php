<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model {
    use HasFactory;
    protected $fillable = ['iso', 'name'];

    public function nrbEstimates() {
        return $this->hasMany(NrbEstimate::class);
    }

    public function networkMembers() {
        return $this->hasMany(NetworkMember::class);
    }
}
