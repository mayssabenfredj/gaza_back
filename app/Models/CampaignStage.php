<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CampaignStage extends Model
{
    protected $fillable = [
        'campaign_id',
        'sort_order',
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'goal_amount',
        'beneficiaries_target',
    ];

    protected $casts = [
        'goal_amount' => 'float',
        'beneficiaries_target' => 'integer',
        'sort_order' => 'integer',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function images()
    {
        return $this->hasMany(CampaignStageImage::class)->orderBy('order');
    }
}
