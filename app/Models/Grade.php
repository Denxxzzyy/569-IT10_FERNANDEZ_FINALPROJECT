<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    public const PASSING_GRADE = 75;

    protected $fillable = ['student_id', 'subject_id', 'grade', 'graded_on', 'remarks'];

    public function isPassing(): bool
    {
        return (float) $this->grade >= self::PASSING_GRADE;
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    protected function casts(): array
    {
        return ['grade' => 'decimal:2', 'graded_on' => 'date'];
    }
}
