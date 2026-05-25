<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\NewsletterSubscriber;
use App\Services\NewsletterMailService;
use Illuminate\Http\Request;

class NewsletterAdminController extends Controller
{
    public function stats()
    {
        return app(NewsletterMailService::class)->audienceCounts();
    }

    public function index(Request $request)
    {
        $limit = max(1, min(100, (int) $request->get('limit', 20)));
        $q = NewsletterSubscriber::query()->active()->orderByDesc('created_at');
        if ($request->filled('search')) {
            $s = '%'.trim($request->search).'%';
            $q->where(function ($x) use ($s) {
                $x->where('email', 'like', $s)->orWhere('name', 'like', $s);
            });
        }
        $data = $q->paginate($limit);
        $items = collect($data->items())->map(function (NewsletterSubscriber $row) {
            return [
                'id' => $row->id,
                'email' => $row->email,
                'name' => $row->name,
                'locale' => $row->locale,
                'createdAt' => $row->created_at ? $row->created_at->toIso8601String() : null,
            ];
        });

        return [
            'data' => $items,
            'meta' => [
                'total' => $data->total(),
                'page' => $data->currentPage(),
                'limit' => $limit,
                'totalPages' => $data->lastPage(),
            ],
        ];
    }

    public function destroy($id)
    {
        $row = NewsletterSubscriber::findOrFail($id);
        $row->update(['unsubscribed_at' => now()]);

        return ['message' => 'Subscriber removed'];
    }

    public function send(Request $request, NewsletterMailService $mail)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'bodyHtml' => 'required|string|max:100000',
            'includeNewsletterSubscribers' => 'boolean',
            'includeDonors' => 'boolean',
        ]);

        $includeNl = filter_var($data['includeNewsletterSubscribers'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $includeDonors = filter_var($data['includeDonors'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if (! $includeNl && ! $includeDonors) {
            abort(422, 'Select at least one audience (newsletter or donors).');
        }

        $user = $request->user();
        $sentById = $user ? $user->id : null;

        $result = $mail->sendCustom(
            $data['subject'],
            $data['bodyHtml'],
            $includeNl,
            $includeDonors,
            $sentById
        );

        return [
            'message' => 'Send completed',
            'sent' => $result['sent'],
            'failed' => $result['failed'],
            'errors' => $result['errors'],
            'userMessage' => $result['userMessage'] ?? null,
            'logId' => $result['logId'],
        ];
    }

    public function emailLogs(Request $request)
    {
        $limit = max(1, min(50, (int) $request->get('limit', 15)));
        $q = EmailLog::query()
            ->with(['sentByUser:id,name,email', 'campaign:id,title_en,title_ar'])
            ->orderByDesc('created_at');

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        $data = $q->paginate($limit);
        $items = collect($data->items())->map(function (EmailLog $log) {
            return $this->formatEmailLog($log, false);
        });

        return [
            'data' => $items,
            'meta' => [
                'total' => $data->total(),
                'page' => $data->currentPage(),
                'limit' => $limit,
                'totalPages' => $data->lastPage(),
            ],
        ];
    }

    public function showEmailLog($id)
    {
        $log = EmailLog::with(['sentByUser:id,name,email', 'campaign:id,title_en,title_ar'])
            ->findOrFail($id);

        return $this->formatEmailLog($log, true);
    }

    protected function formatEmailLog(EmailLog $log, bool $includeBody): array
    {
        return [
            'id' => $log->id,
            'type' => $log->type,
            'subject' => $log->subject,
            'bodyHtml' => $includeBody ? $log->body_html : null,
            'sentBy' => $log->sentByUser ? [
                'id' => $log->sentByUser->id,
                'name' => $log->sentByUser->name,
                'email' => $log->sentByUser->email,
            ] : null,
            'campaign' => $log->campaign ? [
                'id' => $log->campaign->id,
                'titleEn' => $log->campaign->title_en,
                'titleAr' => $log->campaign->title_ar,
            ] : null,
            'includeNewsletterSubscribers' => $log->include_newsletter_subscribers,
            'includeDonors' => $log->include_donors,
            'recipientsCount' => $log->recipients_count,
            'sentCount' => $log->sent_count,
            'failedCount' => $log->failed_count,
            'errors' => $includeBody ? $log->getErrorsArray() : [],
            'createdAt' => $log->created_at ? $log->created_at->toIso8601String() : null,
        ];
    }
}
