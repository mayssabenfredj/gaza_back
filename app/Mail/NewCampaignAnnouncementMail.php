<?php

namespace App\Mail;

use App\Models\Campaign;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCampaignAnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    /** @var Campaign */
    public $campaign;

    /** @var string */
    public $frontendBaseUrl;

    public function __construct(Campaign $campaign, string $frontendBaseUrl)
    {
        $this->campaign = $campaign;
        $this->frontendBaseUrl = $frontendBaseUrl;
    }

    public function build()
    {
        $title = $this->campaign->title_en ?: $this->campaign->title_ar ?: 'Campaign';
        $url = rtrim($this->frontendBaseUrl, '/').'/campaigns/'.$this->campaign->id;

        $bodyHtml = view('mail.partials.campaign-email-body', [
            'campaign' => $this->campaign,
            'url' => $url,
        ])->render();

        return $this->subject('New campaign — '.$title)
            ->view('mail.branded', ['bodyHtml' => $bodyHtml]);
    }
}
