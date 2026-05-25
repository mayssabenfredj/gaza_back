<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Campaign extends Model
{
    public const TYPE_URGENT = 'urgent';
    public const TYPE_ONGOING = 'ongoing';

    protected $fillable = [
        'cover_image', 'title_en', 'title_ar', 'description_en', 'description_ar',
        'cta_text_en', 'cta_text_ar', 'long_description_en', 'long_description_ar',
        'goal_amount', 'raised_amount', 'beneficiaries', 'volunteers',
        'start_date', 'end_date', 'location', 'location_ar', 'is_active', 'order',
        'campaign_type', 'goal_currency',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'goal_amount' => 'float',
        'raised_amount' => 'float',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    public function galleryImages()
    {
        return $this->hasMany(CampaignImage::class)->orderBy('order');
    }

    public function stages()
    {
        return $this->hasMany(CampaignStage::class)->orderBy('sort_order');
    }

    /** Urgent campaign currently within its optional start/end window. */
    public function isUrgentCurrentlyValid(?\DateTimeInterface $now = null): bool
    {
        if ($this->campaign_type !== self::TYPE_URGENT) {
            return false;
        }
        $now = $now ? \Carbon\Carbon::instance($now) : now();
        if ($this->start_date && $this->start_date->gt($now)) {
            return false;
        }
        if ($this->end_date && $this->end_date->lt($now)) {
            return false;
        }

        return true;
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
