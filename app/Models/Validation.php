<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'job',
        'job_description',
        'income',
        'reason_accepted',
        'validator_id',
        'society_id',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class);
    }

    public function validator()
    {
        return $this->belongsTo(Validator::class);
    }
}
