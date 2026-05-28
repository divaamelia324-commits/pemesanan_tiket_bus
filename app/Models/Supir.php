<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supir extends Model
{
    use HasFactory;

    protected $table = 'supir';

    protected $fillable = [
        'name',
        'phone',
        'license_number',
        'status',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'supir_id');
    }
}
