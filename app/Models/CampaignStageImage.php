<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CampaignStageImage extends Model
{
    protected $fillable = ['campaign_stage_id', 'image_path', 'order'];

    protected $casts = ['order' => 'integer'];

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

    public function stage()
    {
        return $this->belongsTo(CampaignStage::class, 'campaign_stage_id');
    }
}
