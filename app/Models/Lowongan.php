<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    /** HRD otomatis diberi tahu saat ada lowongan baru. */
    protected static function booted(): void
    {
        static::created(function (self $lowongan) {
            foreach (User::where('role', 'hrd')->pluck('id') as $id) {
                Notifikasi::create(['user_id' => $id, 'judul' => 'Lowongan baru: ' . $lowongan->judul, 'isi' => 'Admin menambahkan lowongan baru.']);
            }
        });
    }

    protected $table = 'lowongan';
    protected $guarded = [];

    protected $casts = ['batas_lamaran' => 'date'];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class);
    }

    // Lowongan yang masih dibuka & belum lewat batas tanggal
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'buka')
                     ->whereDate('batas_lamaran', '>=', now());
    }
}
