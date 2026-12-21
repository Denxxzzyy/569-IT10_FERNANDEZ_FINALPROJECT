<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['id_number', 'name', 'gender', 'year_level', 'course', 'section_code'];

    public function scopeInAcademicGroup(Builder $query, ?string $course, ?string $year, ?string $section): Builder
    {
        return $query
            ->when(filled($course), fn (Builder $query) => $query->where('students.course', $course))
            ->when(filled($year), fn (Builder $query) => $query->where('students.year_level', $year))
            ->when(filled($section), fn (Builder $query) => $section === 'unassigned'
                ? $query->whereNull('students.section_code')
                : $query->where('students.section_code', $section));
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }
}
