<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EmailLog extends Model
{
    public const TYPE_CUSTOM = 'custom';

    public const TYPE_CAMPAIGN = 'campaign_announcement';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'type',
        'subject',
        'body_html',
        'sent_by',
        'campaign_id',
        'include_newsletter_subscribers',
        'include_donors',
        'recipients_count',
        'sent_count',
        'failed_count',
        'errors_json',
    ];

    protected $casts = [
        'include_newsletter_subscribers' => 'boolean',
        'include_donors' => 'boolean',
        'recipients_count' => 'integer',
        'sent_count' => 'integer',
        'failed_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (! $model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function sentByUser()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function getErrorsArray(): array
    {
        if (! $this->errors_json) {
            return [];
        }
        $decoded = json_decode($this->errors_json, true);

        return is_array($decoded) ? $decoded : [];
    }
}
