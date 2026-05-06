<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Society extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'id_card_number',
        'password',
        'name',
        'born_date',
        'gender',
        'address',
        'regional_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function regional()
    {
        return $this->belongsTo(Regional::class);
    }

    public function validations()
    {
        return $this->hasMany(Validation::class);
    }

    public function applications()
    {
        return $this->hasMany(InstalmentApplySociety::class);
    }
}
