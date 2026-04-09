<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang dapat ditetapkan secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Atribut yang harus disembunyikan untuk serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus dikonversi.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Periksa apakah pengguna adalah superadmin
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Periksa apakah pengguna adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Periksa apakah pengguna adalah peserta
     */
    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }

    /**
     * Pertanyaan yang dibuat oleh pengguna ini (admin)
     */
    public function questions()
    {
        return $this->hasMany(Question::class, 'created_by');
    }

    /**
     * Jawaban yang dikirim oleh pengguna ini (peserta)
     */
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Kegiatan yang dibuat oleh pengguna ini (admin)
     */
    public function createdActivities()
    {
        return $this->hasMany(Activity::class, 'created_by');
    }

    /**
     * Kegiatan di mana pengguna ini adalah peserta
     */
    public function participatingActivities()
    {
        return $this->belongsToMany(Activity::class, 'activity_participants')
            ->withPivot('registered_at')
            ->withTimestamps();
    }

    /**
     * Pengiriman oleh pengguna ini
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Tes Kraepelin oleh pengguna ini
     */
    public function kraepelinTests()
    {
        return $this->hasMany(KraepelinTest::class);
    }
}
