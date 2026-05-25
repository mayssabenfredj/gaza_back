<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::query();
        if ($request->filled('mediaType')) $query->where('media_type', $request->mediaType);
        $limit = (int) $request->get('limit', 20);
        $data = $query->orderBy('order')->orderByDesc('created_at')->paginate($limit);
        return ['data' => $data->items(), 'meta' => ['total' => $data->total(), 'page' => $data->currentPage(), 'limit' => $limit, 'totalPages' => $data->lastPage()]];
    }

    public function store(Request $request) { return Gallery::create($request->validate(['media_type'=>'required|in:IMAGE,VIDEO','url'=>'required|string','title_en'=>'nullable|string','title_ar'=>'nullable|string','description_en'=>'nullable|string','description_ar'=>'nullable|string','order'=>'nullable|integer'])); }
    public function show($id) { return Gallery::findOrFail($id); }
    public function update(Request $request, $id) { $m = Gallery::findOrFail($id); $m->update($request->all()); return $m; }
    public function destroy($id) { Gallery::findOrFail($id)->delete(); return ['message' => 'Gallery item deleted successfully']; }
    public function reorder(Request $request) { foreach ($request->validate(['items'=>'required|array'])['items'] as $item) Gallery::where('id', $item['id'])->update(['order' => $item['order']]); return ['message' => 'Gallery items reordered successfully']; }
}
