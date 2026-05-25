<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * Public — list visible reviews (paginated).
     */
    public function index(Request $request)
    {
        $limit = max(1, min((int) $request->get('limit', 12), 100));
        $page = max(1, (int) $request->get('page', 1));

        $data = Review::visible()
            ->orderByDesc('created_at')
            ->paginate($limit, ['*'], 'page', $page);

        return [
            'data' => $data->items(),
            'meta' => [
                'total'      => $data->total(),
                'page'       => $data->currentPage(),
                'limit'      => $limit,
                'totalPages' => $data->lastPage(),
            ],
        ];
    }

    /**
     * Public — anyone can submit a review.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'    => 'required|string|max:150',
            'country_code' => 'nullable|string|max:3',
            'country_name' => 'nullable|string|max:100',
            'email'        => 'nullable|email|max:191',
            'image'        => 'nullable|string|max:255',
            'content'      => 'required|string|min:5|max:2000',
        ]);

        // Lightweight anti-spam: same IP submitting more than 3 reviews per hour.
        $ip = $request->ip();
        $recent = Review::where('ip_address', $ip)
            ->where('created_at', '>=', now()->subHour())
            ->count();
        if ($recent >= 3) {
            return response()->json([
                'message' => 'You have submitted several reviews recently. Please try again later.',
            ], 429);
        }

        $review = Review::create(array_merge($data, [
            'status'     => Review::STATUS_VISIBLE,
            'ip_address' => $ip,
        ]));

        return response()->json([
            'message' => 'Thank you for your review!',
            'data'    => $review,
        ], 201);
    }

    /**
     * Admin — list all reviews, with optional status filter.
     */
    public function adminIndex(Request $request)
    {
        $q = Review::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(fn ($x) => $x
                ->where('full_name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('country_name', 'like', "%{$s}%")
                ->orWhere('content', 'like', "%{$s}%"));
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $limit = max(1, min((int) $request->get('limit', 20), 100));
        $data = $q->orderByDesc('created_at')->paginate($limit);

        return [
            'data' => $data->items(),
            'meta' => [
                'total'      => $data->total(),
                'page'       => $data->currentPage(),
                'limit'      => $limit,
                'totalPages' => $data->lastPage(),
            ],
            'counts' => [
                'visible' => Review::where('status', Review::STATUS_VISIBLE)->count(),
                'hidden'  => Review::where('status', Review::STATUS_HIDDEN)->count(),
            ],
        ];
    }

    public function show($id)
    {
        return Review::findOrFail($id);
    }

    /**
     * Admin — toggle visibility / edit content.
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $data = $request->validate([
            'status'  => ['sometimes', 'required', Rule::in(Review::STATUSES)],
            'content' => 'sometimes|required|string|min:5|max:2000',
        ]);

        $review->fill($data)->save();

        return $review;
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return ['message' => 'Review deleted successfully'];
    }
}
