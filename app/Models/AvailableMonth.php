<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvailableMonth extends Model
{
    use HasFactory;

    protected $fillable = [
        'instalment_id',
        'month',
        'description',
        'nominal',
    ];

    public function instalment()
    {
        return $this->belongsTo(Instalment::class);
    }
}
