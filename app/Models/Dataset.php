<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dataset extends Model
{
    protected $fillable = [
        'kode',
        'judul',
        'topik_id'
    ];

    public function topik(): BelongsTo
    {
        return $this->belongsTo(Topik::class);
    }
}