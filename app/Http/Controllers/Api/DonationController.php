<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    protected function syncCampaignRaisedForStatusChange(Donation $donation, string $oldStatus, string $newStatus): void
    {
        $oldStatus = strtoupper(trim((string) $oldStatus));
        $newStatus = strtoupper(trim((string) $newStatus));

        if ($oldStatus === $newStatus || ! $donation->campaign_id || trim((string) $donation->campaign_id) === '') {
            return;
        }

        $wasApproved = $oldStatus === 'APPROVED';
        $nowApproved = $newStatus === 'APPROVED';
        if ($wasApproved === $nowApproved) {
            return;
        }

        $delta = Donation::parseAmountUsd($donation->amount);
        if ($delta <= 0) {
            return;
        }

        $campaign = Campaign::lockForUpdate()->find($donation->campaign_id);
        if (! $campaign) {
            return;
        }

        if ($nowApproved) {
            $campaign->raised_amount = (float) $campaign->raised_amount + $delta;
        } else {
            $campaign->raised_amount = max(0.0, (float) $campaign->raised_amount - $delta);
        }
        $campaign->save();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'campaign_id' => 'nullable|string|exists:campaigns,id',
            'payment_method' => 'required|string',
            'receipt_image_path' => 'required|string',
            'amount' => 'required|string',
            'full_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'country' => 'nullable|string',
            'is_zakat' => 'nullable|boolean',
        ]);
        if (array_key_exists('campaign_id', $data) && $data['campaign_id'] !== null) {
            $data['campaign_id'] = trim($data['campaign_id']);
            if ($data['campaign_id'] === '') {
                $data['campaign_id'] = null;
            }
        }

        return Donation::create($data + ['status' => 'PENDING']);
    }

    public function index(Request $request)
    {
        $q = Donation::with('campaign');
        if ($request->filled('campaignId')) $q->where('campaign_id', $request->campaignId);
        if ($request->has('isZakat')) $q->where('is_zakat', filter_var($request->isZakat, FILTER_VALIDATE_BOOLEAN));
        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('search')) { $s = trim($request->search); $q->where(fn($x) => $x->where('full_name','like',"%{$s}%")->orWhere('email','like',"%{$s}%")->orWhere('phone','like',"%{$s}%")->orWhere('country','like',"%{$s}%")->orWhere('amount','like',"%{$s}%")); }
        $limit = (int) $request->get('limit', 20);
        $data = $q->orderByDesc('created_at')->paginate($limit);
        return ['data' => $data->items(), 'meta' => ['total' => $data->total(), 'page' => $data->currentPage(), 'limit' => $limit, 'totalPages' => $data->lastPage()]];
    }

    public function show($id) { return Donation::with('campaign')->findOrFail($id); }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['status' => 'required|in:PENDING,APPROVED,REJECTED']);
        $newStatus = strtoupper(trim($data['status']));

        $d = DB::transaction(function () use ($id, $newStatus) {
            $donation = Donation::whereKey($id)->lockForUpdate()->firstOrFail();
            $oldStatus = (string) $donation->status;

            $this->syncCampaignRaisedForStatusChange($donation, $oldStatus, $newStatus);
            $donation->update(['status' => $newStatus]);

            return $donation->fresh()->load('campaign');
        });

        return $d;
    }

    public function stats()
    {
        $campaignStats = DB::table('donations')->select('campaign_id', DB::raw('count(*) as donationCount'))->where('status', 'APPROVED')->groupBy('campaign_id')->get();
        return [
            'totalDonations' => Donation::count(),
            'pendingCount' => Donation::where('status', 'PENDING')->count(),
            'approvedCount' => Donation::where('status', 'APPROVED')->count(),
            'rejectedCount' => Donation::where('status', 'REJECTED')->count(),
            'zakatCount' => Donation::where('is_zakat', true)->count(),
            'campaignStats' => $campaignStats,
        ];
    }
}
