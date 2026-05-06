<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instalment extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'car',
        'description',
        'price',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function availableMonths()
    {
        return $this->hasMany(AvailableMonth::class);
    }
}
