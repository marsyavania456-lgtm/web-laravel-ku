<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id', 'kode', 'total', 'status',
        'metode_bayar', 'nama_penerima', 'alamat_kirim',
        'catatan', 'approved_at', 'approved_by'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
    public function details()    { return $this->hasMany(TransaksiDetail::class); }

    public static function generateKode(): string
    {
        return 'SJ-' . strtoupper(uniqid());
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'   => '<span class="badge bg-warning text-dark">⏳ Pending</span>',
            'diproses'  => '<span class="badge bg-info">🔄 Diproses</span>',
            'selesai'   => '<span class="badge bg-success">✅ Selesai</span>',
            'ditolak'   => '<span class="badge bg-danger">❌ Ditolak</span>',
            default     => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}