<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'units', 'description', 'semester'];

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }
}
