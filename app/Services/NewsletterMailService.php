<?php

namespace App\Services;

use App\Mail\CustomNewsletterMail;
use App\Mail\NewCampaignAnnouncementMail;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\EmailLog;
use App\Models\NewsletterSubscriber;
use App\Support\MailErrorHumanizer;
use App\Support\MailHtmlSanitizer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterMailService
{
    /**
     * Unique normalized emails for active newsletter subs + distinct donor emails.
     */
    public function collectAudienceEmails(bool $includeNewsletter = true, bool $includeDonors = true): array
    {
        $emails = [];

        if ($includeNewsletter) {
            foreach (NewsletterSubscriber::active()->pluck('email') as $e) {
                $n = $this->norm($e);
                if ($n) {
                    $emails[$n] = true;
                }
            }
        }

        if ($includeDonors) {
            foreach (Donation::query()->whereNotNull('email')->where('email', '!=', '')->distinct()->pluck('email') as $e) {
                $n = $this->norm($e);
                if ($n) {
                    $emails[$n] = true;
                }
            }
        }

        return array_keys($emails);
    }

    public function audienceCounts(): array
    {
        $newsletter = NewsletterSubscriber::active()->count();
        $donorsDistinct = Donation::query()->whereNotNull('email')->where('email', '!=', '')->distinct()->count('email');

        $merged = count($this->collectAudienceEmails(true, true));

        return [
            'newsletterSubscribers' => $newsletter,
            'distinctDonorEmails' => $donorsDistinct,
            'mergedUniqueEmails' => $merged,
        ];
    }

    /**
     * @return array{sent: int, failed: int, errors: string[], logId: string}
     */
    public function sendCustom(
        string $subject,
        string $bodyHtml,
        bool $includeNewsletter = true,
        bool $includeDonors = true,
        ?string $sentByUserId = null
    ): array {
        $sanitizedBody = MailHtmlSanitizer::sanitize($bodyHtml);
        $emails = $this->collectAudienceEmails($includeNewsletter, $includeDonors);
        $sent = 0;
        $failed = 0;
        $errors = [];

        $userMessage = null;

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new CustomNewsletterMail($subject, $sanitizedBody));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                if ($userMessage === null) {
                    $userMessage = MailErrorHumanizer::forUser($e);
                    $errors[] = $userMessage;
                }
                Log::warning('Newsletter custom send failed', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                ]);
                if (MailErrorHumanizer::isAuthFailure($e->getMessage())) {
                    $failed = count($emails) - $sent;
                    break;
                }
            }
        }

        $log = $this->persistLog([
            'type' => EmailLog::TYPE_CUSTOM,
            'subject' => $subject,
            'body_html' => $sanitizedBody,
            'sent_by' => $sentByUserId,
            'campaign_id' => null,
            'include_newsletter_subscribers' => $includeNewsletter,
            'include_donors' => $includeDonors,
            'recipients_count' => count($emails),
            'sent_count' => $sent,
            'failed_count' => $failed,
            'errors' => $errors,
        ]);

        return [
            'sent' => $sent,
            'failed' => $failed,
            'errors' => array_slice($errors, 0, 5),
            'userMessage' => $userMessage,
            'logId' => $log->id,
        ];
    }

    public function notifyNewCampaign(Campaign $campaign, ?string $sentByUserId = null): void
    {
        $base = rtrim((string) config('app.frontend_url'), '/');
        $url = rtrim($base, '/').'/campaigns/'.$campaign->id;
        $title = $campaign->title_en ?: $campaign->title_ar ?: 'Campaign';
        $subject = 'New campaign — '.$title;
        $bodyHtml = view('mail.partials.campaign-email-body', [
            'campaign' => $campaign,
            'url' => $url,
        ])->render();

        $emails = $this->collectAudienceEmails(true, true);
        $sent = 0;
        $failed = 0;
        $errors = [];

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new NewCampaignAnnouncementMail($campaign, $base));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                if ($errors === []) {
                    $errors[] = MailErrorHumanizer::forUser($e);
                }
                Log::warning('New campaign mail failed', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                ]);
                if (MailErrorHumanizer::isAuthFailure($e->getMessage())) {
                    $failed = count($emails) - $sent;
                    break;
                }
            }
        }

        $this->persistLog([
            'type' => EmailLog::TYPE_CAMPAIGN,
            'subject' => $subject,
            'body_html' => $bodyHtml,
            'sent_by' => $sentByUserId,
            'campaign_id' => $campaign->id,
            'include_newsletter_subscribers' => true,
            'include_donors' => true,
            'recipients_count' => count($emails),
            'sent_count' => $sent,
            'failed_count' => $failed,
            'errors' => $errors,
        ]);
    }

    protected function persistLog(array $data): EmailLog
    {
        $errors = $data['errors'] ?? [];

        return EmailLog::create([
            'type' => $data['type'],
            'subject' => $data['subject'],
            'body_html' => $data['body_html'],
            'sent_by' => $data['sent_by'] ?? null,
            'campaign_id' => $data['campaign_id'] ?? null,
            'include_newsletter_subscribers' => $data['include_newsletter_subscribers'],
            'include_donors' => $data['include_donors'],
            'recipients_count' => $data['recipients_count'],
            'sent_count' => $data['sent_count'],
            'failed_count' => $data['failed_count'],
            'errors_json' => count($errors) > 0 ? json_encode(array_slice($errors, 0, 50)) : null,
        ]);
    }

    private function norm(?string $email): ?string
    {
        if ($email === null) {
            return null;
        }
        $e = strtolower(trim($email));

        return filter_var($e, FILTER_VALIDATE_EMAIL) ? $e : null;
    }
}
