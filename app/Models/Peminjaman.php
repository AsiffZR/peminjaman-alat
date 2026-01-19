<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peminjaman extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peminjamen';

    protected $fillable = [
        'user_id',
        'alat_id',
        'tanggal_peminjaman',
        'tanggal_pengembalian_rencana',
        'tanggal_pengembalian_aktual',
        'jumlah',
        'status',
        'keterangan',
        'disetujui_oleh',
        'disetujui_at',
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'tanggal_pengembalian_rencana' => 'date',
        'tanggal_pengembalian_aktual' => 'date',
        'disetujui_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    public function petugasPersetujuan()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    // Helpers
    public function isOverdue()
    {
        return $this->tanggal_pengembalian_rencana < now()->toDateString() && $this->status !== 'dikembalikan';
    }
}
