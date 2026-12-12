<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DutySchedule extends Model
{
    public $timestamps = false;

    protected $table = 'tb_duty_schedules';

    protected $fillable = [
        'user_id',
        'duty_type',
        'duty_date',
        'start_time',
        'end_time',
        'post_assignment',
        'status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'duty_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return array<string, string>
     */
    public static function dutyTypeOptions(): array
    {
        return [
            'ceremony' => 'Piket Upacara',
            'infirmary' => 'Piket UKS',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            'scheduled' => 'Terjadwal',
            'present' => 'Hadir',
            'excused' => 'Izin',
            'substituted' => 'Digantikan',
        ];
    }

    public function dutyTypeLabel(): string
    {
        return self::dutyTypeOptions()[$this->duty_type] ?? $this->duty_type;
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? $this->status;
    }

    public function isCeremony(): bool
    {
        return $this->duty_type === 'ceremony';
    }

    /**
     * Format the duty time range, returning null for ceremony schedules or unset times.
     */
    public function timeRangeLabel(): ?string
    {
        if ($this->isCeremony() || ! $this->start_time) {
            return null;
        }

        $start = substr($this->start_time, 0, 5);

        return $this->end_time ? $start.'–'.substr($this->end_time, 0, 5) : $start;
    }
}
