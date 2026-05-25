<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\VolunteerApplicationController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\NewsletterAdminController;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/auth/signin', [AuthController::class, 'signIn']);
    Route::get('/settings', [SettingsController::class, 'show']);
    Route::get('/team', [TeamController::class, 'index']);
    Route::get('/team/{id}', [TeamController::class, 'show']);
    Route::get('/gallery', [GalleryController::class, 'index']);
    Route::get('/gallery/{id}', [GalleryController::class, 'show']);
    Route::get('/campaign', [CampaignController::class, 'index']);
    Route::get('/campaign/stats', [CampaignController::class, 'stats']);
    Route::get('/campaign/{id}', [CampaignController::class, 'show']);
    Route::post('/donation', [DonationController::class, 'store']);
    Route::get('/donation/stats', [DonationController::class, 'stats']);
    Route::post('/volunteer-application', [VolunteerApplicationController::class, 'store']);

    // Reviews (public listing & submission)
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/partners', [PartnerController::class, 'publicIndex']);

    // Public image upload used by anonymous forms (e.g. leave-a-review).
    // Strict mime + size validation; rate-limited to prevent abuse.
    Route::post('/public/file/upload', [FileController::class, 'publicUpload'])
        ->middleware('throttle:30,1');

    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
        ->middleware('throttle:10,1');

    // Authenticated routes (any logged-in user)
    // `password.changed` blocks every endpoint except /auth/me, /auth/change-password
    // and /auth/logout while the user still has a pending password change.
    Route::middleware(['auth:sanctum', 'password.changed'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::patch('/auth/change-password', [AuthController::class, 'changePassword']);

        // Team
        Route::post('/team', [TeamController::class, 'store'])->middleware('permission:team.create');
        Route::patch('/team/{id}', [TeamController::class, 'update'])->middleware('permission:team.update');
        Route::delete('/team/{id}', [TeamController::class, 'destroy'])->middleware('permission:team.delete');

        // Settings
        Route::put('/settings', [SettingsController::class, 'update'])->middleware('permission:settings.update');

        // Gallery
        Route::post('/gallery', [GalleryController::class, 'store'])->middleware('permission:gallery.create');
        Route::patch('/gallery/{id}', [GalleryController::class, 'update'])->middleware('permission:gallery.update');
        Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->middleware('permission:gallery.delete');
        Route::post('/gallery/reorder', [GalleryController::class, 'reorder'])->middleware('permission:gallery.reorder');

        // Campaigns
        Route::post('/campaign', [CampaignController::class, 'store'])->middleware('permission:campaigns.create');
        Route::patch('/campaign/{id}', [CampaignController::class, 'update'])->middleware('permission:campaigns.update');
        Route::delete('/campaign/{id}', [CampaignController::class, 'destroy'])->middleware('permission:campaigns.delete');
        Route::post('/campaign/reorder', [CampaignController::class, 'reorder'])->middleware('permission:campaigns.reorder');

        // Donations
        Route::get('/donation', [DonationController::class, 'index'])->middleware('permission:donations.view');
        Route::get('/donation/{id}', [DonationController::class, 'show'])->middleware('permission:donations.view');
        Route::patch('/donation/{id}', [DonationController::class, 'update'])->middleware('permission:donations.update');

        // Files
        Route::post('/file/upload', [FileController::class, 'upload'])->middleware('permission:files.upload');
        Route::delete('/file', [FileController::class, 'delete'])->middleware('permission:files.delete');

        // Users management
        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view');
        Route::get('/users/{id}', [UserController::class, 'show'])->middleware('permission:users.view');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create');
        Route::patch('/users/{id}', [UserController::class, 'update'])->middleware('permission:users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware('permission:users.delete');

        // Roles management
        Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view');
        Route::get('/roles/{id}', [RoleController::class, 'show'])->middleware('permission:roles.view');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.create');
        Route::patch('/roles/{id}', [RoleController::class, 'update'])->middleware('permission:roles.update');
        Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->middleware('permission:roles.delete');

        // Permissions catalog (any user that can view roles)
        Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:roles.view');

        // Volunteer applications (admin)
        Route::get('/volunteer-applications', [VolunteerApplicationController::class, 'index'])->middleware('permission:volunteers.view');
        Route::get('/volunteer-applications/{id}', [VolunteerApplicationController::class, 'show'])->middleware('permission:volunteers.view');
        Route::patch('/volunteer-applications/{id}', [VolunteerApplicationController::class, 'update'])->middleware('permission:volunteers.update');
        Route::post('/volunteer-applications/{id}/promote', [VolunteerApplicationController::class, 'promote'])->middleware('permission:volunteers.update');
        Route::delete('/volunteer-applications/{id}', [VolunteerApplicationController::class, 'destroy'])->middleware('permission:volunteers.delete');

        // Reviews (admin)
        Route::get('/admin/reviews', [ReviewController::class, 'adminIndex'])->middleware('permission:reviews.view');
        Route::get('/admin/reviews/{id}', [ReviewController::class, 'show'])->middleware('permission:reviews.view');
        Route::patch('/admin/reviews/{id}', [ReviewController::class, 'update'])->middleware('permission:reviews.update');
        Route::delete('/admin/reviews/{id}', [ReviewController::class, 'destroy'])->middleware('permission:reviews.delete');

        // Partners (homepage logos / collaborations)
        Route::get('/admin/partners', [PartnerController::class, 'adminIndex'])->middleware('permission:partners.view');
        Route::post('/admin/partners', [PartnerController::class, 'store'])->middleware('permission:partners.create');
        Route::get('/admin/partners/{id}', [PartnerController::class, 'show'])->middleware('permission:partners.view');
        Route::patch('/admin/partners/{id}', [PartnerController::class, 'update'])->middleware('permission:partners.update');
        Route::delete('/admin/partners/{id}', [PartnerController::class, 'destroy'])->middleware('permission:partners.delete');
        Route::post('/admin/partners/reorder', [PartnerController::class, 'reorder'])->middleware('permission:partners.reorder');

        // Newsletter (subscribers + broadcast)
        Route::get('/admin/newsletter/stats', [NewsletterAdminController::class, 'stats'])->middleware('permission:newsletter.view');
        Route::get('/admin/newsletter/subscribers', [NewsletterAdminController::class, 'index'])->middleware('permission:newsletter.view');
        Route::delete('/admin/newsletter/subscribers/{id}', [NewsletterAdminController::class, 'destroy'])->middleware('permission:newsletter.view');
        Route::post('/admin/newsletter/send', [NewsletterAdminController::class, 'send'])->middleware('permission:newsletter.send');
        Route::get('/admin/newsletter/email-logs', [NewsletterAdminController::class, 'emailLogs'])->middleware('permission:newsletter.view');
        Route::get('/admin/newsletter/email-logs/{id}', [NewsletterAdminController::class, 'showEmailLog'])->middleware('permission:newsletter.view');
    });
});
