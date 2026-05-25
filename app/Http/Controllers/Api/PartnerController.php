<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    /** Public homepage / site — active partners only. */
    public function publicIndex()
    {
        $items = Partner::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        return ['data' => $items];
    }

    public function adminIndex(Request $request)
    {
        $query = Partner::query()->orderBy('order')->orderByDesc('created_at');
        $limit = (int) $request->get('limit', 50);
        $data = $query->paginate($limit);

        return [
            'data' => $data->items(),
            'meta' => [
                'total' => $data->total(),
                'page' => $data->currentPage(),
                'limit' => $limit,
                'totalPages' => $data->lastPage(),
            ],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_en' => 'nullable|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'website_url' => 'nullable|string|max:2048',
            'logo_path' => 'required|string|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'string|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if (trim((string) ($data['name_en'] ?? '')) === '' && trim((string) ($data['name_ar'] ?? '')) === '') {
            return response()->json([
                'message' => 'Provide at least one name (English or Arabic).',
                'errors' => ['name_en' => ['At least one of name_en or name_ar is required.']],
            ], 422);
        }

        $partner = Partner::create([
            'name_en' => $data['name_en'] ?? null,
            'name_ar' => $data['name_ar'] ?? null,
            'website_url' => $data['website_url'] ?? null,
            'logo_path' => $data['logo_path'],
            'images' => $data['images'] ?? [],
            'order' => $data['order'] ?? 0,
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ]);

        return $partner;
    }

    public function show(string $id)
    {
        return Partner::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $partner = Partner::findOrFail($id);

        $data = $request->validate([
            'name_en' => 'nullable|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'website_url' => 'nullable|string|max:2048',
            'logo_path' => 'sometimes|required|string|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'string|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $partner->fill($data);

        if (trim((string) ($partner->name_en ?? '')) === '' && trim((string) ($partner->name_ar ?? '')) === '') {
            return response()->json([
                'message' => 'Provide at least one name (English or Arabic).',
                'errors' => ['name_en' => ['At least one of name_en or name_ar is required.']],
            ], 422);
        }

        $partner->save();

        return $partner->fresh();
    }

    public function destroy(string $id)
    {
        Partner::findOrFail($id)->delete();

        return ['message' => 'Partner deleted successfully'];
    }

    public function reorder(Request $request)
    {
        $payload = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|string',
            'items.*.order' => 'required|integer',
        ]);

        foreach ($payload['items'] as $item) {
            Partner::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return ['message' => 'Partners reordered successfully'];
    }
}
