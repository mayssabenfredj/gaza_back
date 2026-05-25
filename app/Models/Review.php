<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Review extends Model
{
    use HasFactory;

    public const STATUS_VISIBLE = 'visible';
    public const STATUS_HIDDEN = 'hidden';

    public const STATUSES = [
        self::STATUS_VISIBLE,
        self::STATUS_HIDDEN,
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'full_name',
        'country_code',
        'country_name',
        'email',
        'image',
        'content',
        'status',
        'ip_address',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function scopeVisible($query)
    {
        return $query->where('status', self::STATUS_VISIBLE);
    }
}
