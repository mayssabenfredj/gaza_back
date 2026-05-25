<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $query = TeamMember::query();
        if ($request->filled('memberType')) $query->where('member_type', $request->memberType);
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('full_name_en', 'like', "%{$s}%")->orWhere('full_name_ar', 'like', "%{$s}%")->orWhere('role_en', 'like', "%{$s}%")->orWhere('role_ar', 'like', "%{$s}%");
            });
        }
        $limit = (int) $request->get('limit', 10);
        $data = $query->orderByDesc('created_at')->paginate($limit);
        return ['data' => $data->items(), 'meta' => ['total' => $data->total(), 'page' => $data->currentPage(), 'limit' => $limit, 'totalPages' => $data->lastPage()]];
    }

    public function store(Request $request) { return TeamMember::create($request->validate(['full_name_en'=>'required|string','full_name_ar'=>'required|string','description_en'=>'required|string','description_ar'=>'required|string','role_en'=>'nullable|string','role_ar'=>'nullable|string','member_type'=>'required|in:CORE_TEAM,VOLUNTEER','type_en'=>'required|string','type_ar'=>'required|string','image'=>'nullable|string'])); }
    public function show($id) { return TeamMember::findOrFail($id); }
    public function update(Request $request, $id) { $m = TeamMember::findOrFail($id); $m->update($request->all()); return $m; }
    public function destroy($id) { TeamMember::findOrFail($id)->delete(); return ['message' => 'Team member deleted successfully']; }
}
