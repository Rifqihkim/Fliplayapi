<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'genre',
        'release_year',
        'description',
        'thumbnail',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function collectors(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
