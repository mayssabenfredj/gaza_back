<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VolunteerApplicationController extends Controller
{
    /**
     * Public endpoint — anyone can submit a volunteer application.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'    => 'required|string|max:150',
            'email'        => 'required|email|max:191',
            'phone'        => 'required|string|max:50',
            'country_code' => 'nullable|string|max:3',
            'country_name' => 'required|string|max:100',
            'address'      => 'nullable|string|max:255',
            'about'        => 'required|string|max:2000',
            'why_join'     => 'required|string|max:2000',
            'how_help'     => 'required|string|max:2000',
        ]);

        // Prevent obvious flood: same email already pending or contacted today.
        $existing = VolunteerApplication::where('email', $data['email'])
            ->whereIn('status', [
                VolunteerApplication::STATUS_PENDING,
                VolunteerApplication::STATUS_CONTACTED,
            ])
            ->where('created_at', '>=', now()->subDay())
            ->exists();

        if ($existing) {
            return response()->json([
                'message' => 'A pending application with this email already exists. Please wait until we contact you.',
            ], 422);
        }

        $application = VolunteerApplication::create(array_merge($data, [
            'status' => VolunteerApplication::STATUS_PENDING,
        ]));

        return response()->json([
            'message' => 'Your application has been submitted. Our team will contact you soon.',
            'data'    => $application,
        ], 201);
    }

    /**
     * Admin — paginated list with optional filters.
     */
    public function index(Request $request)
    {
        $q = VolunteerApplication::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(fn ($x) => $x
                ->where('full_name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%")
                ->orWhere('country_name', 'like', "%{$s}%"));
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $limit = (int) $request->get('limit', 20);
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
                'pending'   => VolunteerApplication::where('status', VolunteerApplication::STATUS_PENDING)->count(),
                'contacted' => VolunteerApplication::where('status', VolunteerApplication::STATUS_CONTACTED)->count(),
                'approved'  => VolunteerApplication::where('status', VolunteerApplication::STATUS_APPROVED)->count(),
                'rejected'  => VolunteerApplication::where('status', VolunteerApplication::STATUS_REJECTED)->count(),
            ],
        ];
    }

    public function show($id)
    {
        return VolunteerApplication::findOrFail($id);
    }

    /**
     * Admin — update status / notes.
     */
    public function update(Request $request, $id)
    {
        $application = VolunteerApplication::findOrFail($id);

        $data = $request->validate([
            'status'      => ['sometimes', 'required', Rule::in(VolunteerApplication::STATUSES)],
            'admin_notes' => 'sometimes|nullable|string|max:2000',
        ]);

        if (isset($data['status']) && $data['status'] !== $application->status) {
            $application->status = $data['status'];
            $application->reviewed_by = optional($request->user())->id;
            $application->reviewed_at = now();
        }

        if (array_key_exists('admin_notes', $data)) {
            $application->admin_notes = $data['admin_notes'];
        }

        $application->save();

        return $application;
    }

    /**
     * Admin — promote an approved application to a team member.
     * Creates the team member then marks the application approved.
     *
     * Note: most of the frontend flow now redirects to the regular team form
     * (which fills the bilingual fields properly). This endpoint is kept as a
     * fallback for quick promotions; it fills missing Arabic fields with sane
     * defaults so the NOT NULL columns on `team_members` never crash.
     */
    public function promote(Request $request, $id)
    {
        $application = VolunteerApplication::findOrFail($id);

        $data = $request->validate([
            'full_name_en'   => 'nullable|string|max:150',
            'full_name_ar'   => 'nullable|string|max:150',
            'role_en'        => 'required|string|max:150',
            'role_ar'        => 'nullable|string|max:150',
            'description_en' => 'nullable|string|max:2000',
            'description_ar' => 'nullable|string|max:2000',
            'member_type'    => 'nullable|in:CORE_TEAM,VOLUNTEER',
            'type_en'        => 'nullable|string|max:100',
            'type_ar'        => 'nullable|string|max:100',
            'image'          => 'nullable|string|max:255',
        ]);

        $fullNameEn    = $data['full_name_en']   ?? $application->full_name;
        $descriptionEn = $data['description_en'] ?? $application->about;
        $memberType    = $data['member_type']    ?? 'VOLUNTEER';

        // Sane defaults for required Arabic fields when not provided.
        $fullNameAr    = $data['full_name_ar']   ?? $fullNameEn;
        $descriptionAr = $data['description_ar'] ?? $descriptionEn;
        $roleAr        = $data['role_ar']        ?? $data['role_en'];
        $typeEn        = $data['type_en']        ?? ($memberType === 'CORE_TEAM' ? 'Core Team' : 'Volunteers');
        $typeAr        = $data['type_ar']        ?? ($memberType === 'CORE_TEAM' ? 'الفريق الأساسي' : 'سفراء العطاء - المتطوعون');

        $member = TeamMember::create([
            'full_name_en'   => $fullNameEn,
            'full_name_ar'   => $fullNameAr,
            'role_en'        => $data['role_en'],
            'role_ar'        => $roleAr,
            'description_en' => $descriptionEn,
            'description_ar' => $descriptionAr,
            'member_type'    => $memberType,
            'type_en'        => $typeEn,
            'type_ar'        => $typeAr,
            'image'          => $data['image'] ?? null,
        ]);

        $application->status = VolunteerApplication::STATUS_APPROVED;
        $application->reviewed_by = optional($request->user())->id;
        $application->reviewed_at = now();
        $application->save();

        return response()->json([
            'message'     => 'Volunteer added to the team.',
            'team_member' => $member,
            'application' => $application,
        ]);
    }

    public function destroy($id)
    {
        $application = VolunteerApplication::findOrFail($id);
        $application->delete();
        return ['message' => 'Application deleted successfully'];
    }
}
