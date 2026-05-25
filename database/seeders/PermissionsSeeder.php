<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    /**
     * Default permissions catalog.
     * Each permission name is `<group>.<action>` so it is easy to read in UI and middleware.
     */
    public function run()
    {
        $permissions = [
            // Dashboard
            ['dashboard.view', 'View dashboard', 'dashboard'],

            // Users
            ['users.view', 'View users', 'users'],
            ['users.create', 'Create users', 'users'],
            ['users.update', 'Update users', 'users'],
            ['users.delete', 'Delete users', 'users'],

            // Roles
            ['roles.view', 'View roles', 'roles'],
            ['roles.create', 'Create roles', 'roles'],
            ['roles.update', 'Update roles', 'roles'],
            ['roles.delete', 'Delete roles', 'roles'],

            // Campaigns
            ['campaigns.view', 'View campaigns', 'campaigns'],
            ['campaigns.create', 'Create campaigns', 'campaigns'],
            ['campaigns.update', 'Update campaigns', 'campaigns'],
            ['campaigns.delete', 'Delete campaigns', 'campaigns'],
            ['campaigns.reorder', 'Reorder campaigns', 'campaigns'],

            // Team
            ['team.view', 'View team members', 'team'],
            ['team.create', 'Create team members', 'team'],
            ['team.update', 'Update team members', 'team'],
            ['team.delete', 'Delete team members', 'team'],

            // Gallery
            ['gallery.view', 'View gallery items', 'gallery'],
            ['gallery.create', 'Create gallery items', 'gallery'],
            ['gallery.update', 'Update gallery items', 'gallery'],
            ['gallery.delete', 'Delete gallery items', 'gallery'],
            ['gallery.reorder', 'Reorder gallery items', 'gallery'],

            // Donations
            ['donations.view', 'View donations', 'donations'],
            ['donations.update', 'Update donation status', 'donations'],

            // Settings
            ['settings.view', 'View site settings', 'settings'],
            ['settings.update', 'Update site settings', 'settings'],

            // Files
            ['files.upload', 'Upload files', 'files'],
            ['files.delete', 'Delete files', 'files'],

            // Volunteer applications
            ['volunteers.view', 'View volunteer applications', 'volunteers'],
            ['volunteers.update', 'Update volunteer applications', 'volunteers'],
            ['volunteers.delete', 'Delete volunteer applications', 'volunteers'],

            // Reviews / testimonials
            ['reviews.view', 'View all reviews', 'reviews'],
            ['reviews.update', 'Hide / show / edit reviews', 'reviews'],
            ['reviews.delete', 'Delete reviews', 'reviews'],

            // Partners (trusted collaborators / logos on site)
            ['partners.view', 'View partners', 'partners'],
            ['partners.create', 'Create partners', 'partners'],
            ['partners.update', 'Update partners', 'partners'],
            ['partners.delete', 'Delete partners', 'partners'],
            ['partners.reorder', 'Reorder partners', 'partners'],

            // Newsletter
            ['newsletter.view', 'View newsletter subscribers', 'newsletter'],
            ['newsletter.send', 'Send newsletter emails', 'newsletter'],
        ];

        foreach ($permissions as [$name, $display, $group]) {
            Permission::updateOrCreate(
                ['name' => $name],
                ['display_name' => $display, 'group' => $group]
            );
        }
    }
}
