<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncCampaignRaisedFromDonations extends Command
{
    protected $signature = 'campaigns:sync-raised-from-donations';

    protected $description = 'Recalcule campaigns.raised_amount à partir des dons APPROVED (montants parsés en USD).';

    public function handle(): int
    {
        $donations = Donation::query()
            ->where('status', 'APPROVED')
            ->whereNotNull('campaign_id')
            ->get(['campaign_id', 'amount']);

        $sums = [];
        foreach ($donations as $d) {
            $cid = trim((string) $d->campaign_id);
            if ($cid === '') {
                continue;
            }
            $sums[$cid] = ($sums[$cid] ?? 0.0) + Donation::parseAmountUsd($d->amount);
        }

        DB::transaction(function () use ($sums) {
            foreach (Campaign::query()->orderBy('id')->lockForUpdate()->cursor() as $campaign) {
                $sum = (float) ($sums[$campaign->id] ?? 0.0);
                $before = (float) $campaign->raised_amount;

                if (abs($before - $sum) > 0.000001) {
                    $this->line(sprintf('Campagne %s : raised %.2f → %.2f', $campaign->id, $before, $sum));
                }

                $campaign->raised_amount = $sum;
                $campaign->save();
            }
        });

        $this->info('Terminé : raised_amount aligné sur les dons approuvés.');

        return Command::SUCCESS;
    }
}
