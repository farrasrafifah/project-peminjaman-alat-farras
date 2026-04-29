<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class peminjaman extends Model
{
    protected $table = 'peminjamans';
    protected $fillable = [
        'user_id',
        'alat_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tgl_dikembalikan',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->BelongsTo(user::class);
    }
    public function alat(): BelongsTo
    {
        return $this->BelongsTo(Alat::class);
    }
}
