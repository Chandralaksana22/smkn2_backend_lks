<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstalmentApplySociety extends Model
{
    use HasFactory;

    protected $table = 'instalment_apply_societies';

    protected $fillable = [
        'notes',
        'available_month_id',
        'date',
        'society_id',
        'instalment_id',
        'status',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class);
    }

    public function instalment()
    {
        return $this->belongsTo(Instalment::class);
    }

    public function availableMonth()
    {
        return $this->belongsTo(AvailableMonth::class);
    }
}
