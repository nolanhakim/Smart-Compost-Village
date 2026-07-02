<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompostLog extends Model
{
    use HasFactory;

    protected $table = 'compost_logs';

    protected $fillable = [
        'user_id',
        'nama_penyumbang',
        'wilayah_rw',
        'berat_sampah',
        'jenis_sampah',
        'tanggal_input',
        'tanggal_panen_estimasi',
        'sync_status',
    ];

    /**
     * Get the user that owns the compost log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
