<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Dapatkan admin yang membuat kegiatan ini
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Dapatkan tes dalam kegiatan ini
     */
    public function activityTests()
    {
        return $this->hasMany(ActivityTest::class);
    }

    /**
     * Dapatkan tipe tes dalam kegiatan ini
     */
    public function testTypes()
    {
        return $this->belongsToMany(TestType::class, 'activity_tests')
            ->withPivot('duration_minutes', 'instructions')
            ->withTimestamps();
    }

    /**
     * Dapatkan peserta dalam kegiatan ini
     */
    public function participants()
    {
        return $this->belongsToMany(User::class, 'activity_participants')
            ->withPivot('registered_at')
            ->withTimestamps();
    }

    /**
     * Dapatkan pengiriman untuk kegiatan ini
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Dapatkan tes Kraepelin untuk kegiatan ini
     */
    public function kraepelinTests()
    {
        return $this->hasMany(KraepelinTest::class);
    }

    /**
     * Periksa apakah kegiatan aktif
     */
    public function isActive()
    {
        return $this->status === self::STATUS_ACTIVE
            && now()->between($this->start_date, $this->end_date);
    }

    /**
     * Tandai otomatis kegiatan aktif yang kadaluarsa sebagai selesai.
     */
    public static function deactivateExpired(): void
    {
        static::query()
            ->where('status', self::STATUS_ACTIVE)
            ->whereDate('end_date', '<', now()->toDateString())
            ->update(['status' => self::STATUS_COMPLETED]);
    }

    /**
     * Periksa apakah pengguna adalah peserta
     */
    public function hasParticipant($userId)
    {
        return $this->participants()->where('user_id', $userId)->exists();
    }
}
