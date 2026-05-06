<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Validator extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'name',
    ];

    public function validations()
    {
        return $this->hasMany(Validation::class);
    }
}
