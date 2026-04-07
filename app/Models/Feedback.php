<?php

namespace App\Models;

use App\Models\Aspirasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'feedback';

    // Matikan timestamps jika kamu hanya ingin 'created_at' manual
    public $timestamps = false;

    protected $fillable = ['aspirasi_id', 'author', 'keterangan', 'created_at'];

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class, 'aspirasi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user')->withTrashed();
    }
}
