<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Donation extends Model
{
    protected $fillable = [
        'campaign_id', 'payment_method', 'receipt_image_path', 'amount', 'full_name',
        'email', 'phone', 'country', 'is_zakat', 'status',
    ];

    protected $casts = ['is_zakat' => 'boolean'];

    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Extract a positive USD numeric value from the stored `amount` string
     * (e.g. "100 USD", "1,250.50", "$500", Arabic/Unicode spaces).
     */
    public static function parseAmountUsd(?string $amount): float
    {
        if ($amount === null || trim($amount) === '') {
            return 0.0;
        }

        $normalized = preg_replace('/[\x{00A0}\x{202F}\x{2007}]/u', ' ', $amount);
        $normalized = preg_replace('/\s+/u', '', $normalized);

        if (preg_match('/-?[\d][\d,]*(?:\.\d+)?/', $normalized, $m)) {
            $s = str_replace(',', '', $m[0]);
            $v = (float) $s;

            return $v > 0 ? $v : 0.0;
        }

        return 0.0;
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }
}
