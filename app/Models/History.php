<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class History extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'type',
        'original_text',
        'output_text',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($history) {
            $history->uuid = Str::uuid()->toString();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}