<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aspirasi extends Model
{
    use SoftDeletes;

    protected $table = 'aspirasi';

    protected $fillable = [
        'title', 'id_user', 'deskripsi', 'foto',
        'lokasi', 'category_id', 'status', 'deleted_by'
    ];

    // Relasi ke User (Pembuat Aspirasi)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi ke Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Relasi ke Feedback
    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class, 'aspirasi_id')->latest();
    }

    // Relasi ke User yang menghapus (optional)
    public function destroyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
