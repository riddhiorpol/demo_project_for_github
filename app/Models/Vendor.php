<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'business_name',
        'business_type',
        'phone',
        'address',
        'description',
        'user_id',
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
