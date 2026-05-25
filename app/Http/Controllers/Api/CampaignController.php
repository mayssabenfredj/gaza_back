<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignImage;
use App\Models\CampaignStage;
use App\Models\CampaignStageImage;
use App\Services\NewsletterMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        if ($request->boolean('featured')) {
            return $this->featuredIndex($request);
        }

        $with = ['galleryImages', 'stages.images'];
        $query = Campaign::query()->with($with);
        if ($request->has('isActive')) {
            $query->where('is_active', filter_var($request->isActive, FILTER_VALIDATE_BOOLEAN));
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title_en', 'like', "%{$s}%")
                    ->orWhere('title_ar', 'like', "%{$s}%")
                    ->orWhere('description_en', 'like', "%{$s}%")
                    ->orWhere('description_ar', 'like', "%{$s}%");
            });
        }

        $forPublic = $request->boolean('forPublic');
        if ($forPublic) {
            $this->applyPublicVisibilityFilter($query);
            $query->orderByRaw('CASE WHEN campaign_type = ? THEN 0 ELSE 1 END', [Campaign::TYPE_URGENT])
                ->orderBy('order')
                ->orderByDesc('created_at');
        } else {
            $query->orderBy('order')->orderByDesc('created_at');
        }

        $limit = (int) $request->get('limit', 20);
        $data = $query->paginate($limit);
        $rows = collect($data->items())->map(function ($c) {
            return $this->formatCampaignResponse($c);
        });

        return [
            'data' => $rows,
            'meta' => [
                'total' => $data->total(),
                'page' => $data->currentPage(),
                'limit' => $limit,
                'totalPages' => $data->lastPage(),
            ],
        ];
    }

    /**
     * Home page: fill up to `limit` with valid urgent campaigns first, then ongoing by display order.
     */
    protected function featuredIndex(Request $request): array
    {
        $limit = max(1, min(20, (int) $request->get('limit', 3)));
        $now = now();
        $with = ['galleryImages', 'stages.images'];

        $urgent = Campaign::query()
            ->with($with)
            ->where('is_active', true)
            ->where('campaign_type', Campaign::TYPE_URGENT)
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        $merged = $urgent;
        if ($merged->count() < $limit) {
            $take = $limit - $merged->count();
            $existingIds = $merged->pluck('id')->all();
            $ongoing = Campaign::query()
                ->with($with)
                ->where('is_active', true)
                ->where('campaign_type', Campaign::TYPE_ONGOING)
                ->whereNotIn('id', $existingIds)
                ->orderBy('order')
                ->orderByDesc('created_at')
                ->limit($take)
                ->get();
            $merged = $merged->concat($ongoing);
        }

        $rows = $merged->take($limit)->map(function ($c) {
            return $this->formatCampaignResponse($c);
        });

        return [
            'data' => $rows,
            'meta' => [
                'total' => $rows->count(),
                'page' => 1,
                'limit' => $limit,
                'totalPages' => 1,
            ],
        ];
    }

    public function store(Request $request)
    {
        // Note: first argument must be the variable `$request`, not `Request $request`
        // (the latter is invalid inside a function call and triggers a parse error).
        $validated = $this->validateCampaignData($request, null);
        $images = $validated['galleryImages'] ?? [];
        $stages = $validated['stages'] ?? [];
        unset($validated['galleryImages'], $validated['stages']);

        $campaign = Campaign::create($validated);
        $this->syncGallery($campaign->id, $images);
        $this->syncStagesForType($campaign->id, $validated['campaign_type'], $stages);

        try {
            $sentById = $request->user() ? $request->user()->id : null;
            app(NewsletterMailService::class)->notifyNewCampaign($campaign->fresh(), $sentById);
        } catch (\Throwable $e) {
            Log::error('notifyNewCampaign: '.$e->getMessage());
        }

        return $this->show($campaign->id);
    }

    public function show($id)
    {
        $campaign = Campaign::with(['galleryImages', 'stages.images'])->findOrFail($id);

        return $this->formatCampaignResponse($campaign);
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);
        $data = $this->validateCampaignData($request, $campaign);
        $images = array_key_exists('galleryImages', $data) ? ($data['galleryImages'] ?? []) : null;
        $stages = array_key_exists('stages', $data) ? ($data['stages'] ?? []) : null;
        unset($data['galleryImages'], $data['stages']);

        $newType = $data['campaign_type'] ?? $campaign->campaign_type;
        $campaign->update($data);

        if ($images !== null) {
            $this->syncGallery($id, $images);
        }

        if ($newType === Campaign::TYPE_URGENT) {
            $this->syncStages($id, []);
        } elseif ($stages !== null) {
            $this->syncStages($id, $stages);
        }

        return $this->show($id);
    }

    public function destroy($id)
    {
        Campaign::findOrFail($id)->delete();

        return ['message' => 'Campaign deleted successfully'];
    }

    public function reorder(Request $request)
    {
        foreach ($request->validate(['items' => 'required|array'])['items'] as $item) {
            Campaign::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return ['message' => 'Campaigns reordered successfully'];
    }

    public function stats()
    {
        $c = Campaign::where('is_active', true)->get();
        $goal = $c->sum(function ($x) {
            return (float) $x->goal_amount;
        });
        $raised = (float) $c->sum('raised_amount');

        return [
            'totalCampaigns' => $c->count(),
            'totalBeneficiaries' => $c->sum('beneficiaries'),
            'totalRaised' => $raised,
            'totalGoal' => $goal,
            'averageProgress' => $goal > 0 ? (int) round(($raised / $goal) * 100) : 0,
        ];
    }

    protected function applyPublicVisibilityFilter($query): void
    {
        $now = now();
        $query->where(function ($q) use ($now) {
            $q->where('campaign_type', Campaign::TYPE_ONGOING)
                ->orWhere(function ($q2) use ($now) {
                    $q2->where('campaign_type', Campaign::TYPE_URGENT)
                        ->where(function ($q3) use ($now) {
                            $q3->whereNull('end_date')->orWhere('end_date', '>=', $now);
                        })
                        ->where(function ($q3) use ($now) {
                            $q3->whereNull('start_date')->orWhere('start_date', '<=', $now);
                        });
                });
        });
    }

    protected function validateCampaignData(Request $request, Campaign $existing = null): array
    {
        $fallbackType = $existing !== null ? $existing->campaign_type : Campaign::TYPE_ONGOING;

        $data = $request->validate([
            'cover_image' => ($existing ? 'sometimes|' : '').'required|string|max:500',
            'title_en' => ($existing ? 'sometimes|' : '').'required|string|max:255',
            'title_ar' => ($existing ? 'sometimes|' : '').'required|string|max:255',
            'description_en' => ($existing ? 'sometimes|' : '').'required|string',
            'description_ar' => ($existing ? 'sometimes|' : '').'required|string',
            'cta_text_en' => ($existing ? 'sometimes|' : '').'required|string|max:255',
            'cta_text_ar' => ($existing ? 'sometimes|' : '').'required|string|max:255',
            'long_description_en' => 'nullable|string',
            'long_description_ar' => 'nullable|string',
            'goal_amount' => [
                Rule::requiredIf(function () use ($request, $fallbackType) {
                    return ($request->input('campaign_type', $fallbackType)) === Campaign::TYPE_URGENT;
                }),
                'nullable', 'numeric', 'min:0',
            ],
            'raised_amount' => 'nullable|numeric|min:0',
            'beneficiaries' => 'nullable|integer|min:0',
            'volunteers' => 'nullable|integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => [
                Rule::requiredIf(function () use ($request, $fallbackType) {
                    return ($request->input('campaign_type', $fallbackType)) === Campaign::TYPE_URGENT;
                }),
                'nullable', 'date',
            ],
            'location' => 'nullable|string|max:255',
            'location_ar' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
            'order' => 'sometimes|integer|min:0',
            'campaign_type' => 'sometimes|in:urgent,ongoing',
            'goal_currency' => [
                Rule::requiredIf(function () use ($request, $fallbackType) {
                    return ($request->input('campaign_type', $fallbackType)) === Campaign::TYPE_URGENT;
                }),
                'nullable', 'string', 'size:3',
            ],
            'galleryImages' => 'sometimes|array',
            'galleryImages.*' => 'string|max:500',
            'stages' => 'sometimes|array',
            'stages.*.title_en' => 'nullable|string|max:255',
            'stages.*.title_ar' => 'nullable|string|max:255',
            'stages.*.description_en' => 'nullable|string',
            'stages.*.description_ar' => 'nullable|string',
            'stages.*.goal_amount' => 'nullable|numeric|min:0',
            'stages.*.beneficiaries_target' => 'nullable|integer|min:0',
            'stages.*.images' => 'nullable|array',
            'stages.*.images.*' => 'string|max:500',
        ]);

        $type = $data['campaign_type'] ?? ($existing !== null ? $existing->campaign_type : Campaign::TYPE_ONGOING);

        if ($type === Campaign::TYPE_URGENT) {
            if (empty($data['goal_amount']) || (float) $data['goal_amount'] <= 0) {
                abort(422, 'Urgent campaigns require a financial goal greater than zero.');
            }
            if (empty($data['end_date'])) {
                abort(422, 'Urgent campaigns require an end date.');
            }
            if (! empty($data['start_date']) && ! empty($data['end_date'])) {
                if (strtotime($data['start_date']) > strtotime($data['end_date'])) {
                    abort(422, 'end_date must be on or after start_date');
                }
            }
            $data['goal_currency'] = 'USD';
            $data['stages'] = [];
        } else {
            $data['goal_currency'] = 'USD';
        }

        if (! isset($data['galleryImages']) && ! $existing) {
            $data['galleryImages'] = [];
        }

        $data['campaign_type'] = $type;

        return $data;
    }

    protected function syncGallery(string $campaignId, array $paths): void
    {
        CampaignImage::where('campaign_id', $campaignId)->delete();
        foreach ($paths as $i => $path) {
            CampaignImage::create([
                'campaign_id' => $campaignId,
                'image_path' => $path,
                'order' => $i,
            ]);
        }
    }

    protected function syncStagesForType(string $campaignId, string $type, array $stages): void
    {
        if ($type === Campaign::TYPE_URGENT) {
            $this->syncStages($campaignId, []);

            return;
        }
        $this->syncStages($campaignId, $stages);
    }

    protected function syncStages(string $campaignId, array $stages): void
    {
        CampaignStage::where('campaign_id', $campaignId)->delete();
        foreach ($stages as $i => $row) {
            $stage = CampaignStage::create([
                'campaign_id' => $campaignId,
                'sort_order' => $i,
                'title_en' => $row['title_en'] ?? null,
                'title_ar' => $row['title_ar'] ?? null,
                'description_en' => $row['description_en'] ?? null,
                'description_ar' => $row['description_ar'] ?? null,
                'goal_amount' => $row['goal_amount'] ?? null,
                'beneficiaries_target' => $row['beneficiaries_target'] ?? null,
            ]);
            foreach (($row['images'] ?? []) as $j => $path) {
                CampaignStageImage::create([
                    'campaign_stage_id' => $stage->id,
                    'image_path' => $path,
                    'order' => $j,
                ]);
            }
        }
    }

    protected function formatCampaignResponse(Campaign $c): array
    {
        $c->loadMissing(['galleryImages', 'stages.images']);
        $out = $c->withoutRelations()->toArray();
        $out['galleryImages'] = $c->galleryImages->pluck('image_path')->values()->all();
        $out['stages'] = $c->stages->sortBy('sort_order')->values()->map(function ($s) {
            return [
                'id' => $s->id,
                'sort_order' => $s->sort_order,
                'title_en' => $s->title_en,
                'title_ar' => $s->title_ar,
                'description_en' => $s->description_en,
                'description_ar' => $s->description_ar,
                'goal_amount' => $s->goal_amount,
                'beneficiaries_target' => $s->beneficiaries_target,
                'images' => $s->images->sortBy('order')->pluck('image_path')->values()->all(),
            ];
        })->all();

        return $out;
    }
}
