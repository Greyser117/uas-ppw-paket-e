<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topik extends Model
{
    protected $fillable = ['nama'];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }
}