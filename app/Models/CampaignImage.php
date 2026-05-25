<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CampaignImage extends Model
{
    protected $fillable = ['campaign_id', 'image_path', 'order'];

    public $incrementing = false;
    protected $keyType = 'string';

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
