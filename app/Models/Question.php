<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    public $timestamps = false;

    protected $table = 'ms_questions';

    protected $fillable = [
        'quiz_id',
        'question_text',
        'question_image',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'option_e',
        'correct_answer',
        'points',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'question_id');
    }

    /**
     * Return active answer options keyed by letter.
     *
     * @return array<string, string>
     */
    public function optionsArray(): array
    {
        $options = [
            'A' => $this->option_a,
            'B' => $this->option_b,
        ];

        foreach (['C' => $this->option_c, 'D' => $this->option_d, 'E' => $this->option_e] as $letter => $text) {
            if (filled($text)) {
                $options[$letter] = $text;
            }
        }

        return $options;
    }

    public function optionText(?string $letter): ?string
    {
        if (! $letter) {
            return null;
        }

        return $this->optionsArray()[strtoupper($letter)] ?? null;
    }
}
