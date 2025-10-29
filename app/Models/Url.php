<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $expires_at
 * @method static where(string $string, string $short_code)
 * @method static create(array $array)
 */
class Url extends Model
{
    protected $fillable = [
        'original_url', 'short_code', 'expires_at'
    ];

    protected array $dates = ['expires_at'];

    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThan($this->expires_at);
    }

    public function visits()
    {
        return $this->hasMany(UrlVisit::class);
    }
}
