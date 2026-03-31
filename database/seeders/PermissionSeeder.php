<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Admin;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // ============ 1. إنشاء الصلاحيات ============
        $permissionsData = [
            // System
            ['name' => 'Clear System Cache', 'slug' => 'system_clear_cache', 'module' => 'System'],
            ['name' => 'Access Admin Login', 'slug' => 'admin_login', 'module' => 'System'],
            
            // Admin Management
            ['name' => 'View Own Admin Profile', 'slug' => 'view_admin_profile', 'module' => 'Admin'],
            ['name' => 'View Admins', 'slug' => 'view_admins', 'module' => 'Admin'],
            ['name' => 'Create Admin', 'slug' => 'create_admin', 'module' => 'Admin'],
            ['name' => 'Edit Admins', 'slug' => 'edit_admin', 'module' => 'Admin'],
            ['name' => 'Edit Own Admin Profile', 'slug' => 'edit_admin_profiles', 'module' => 'Admin'],
            ['name' => 'Delete Admin', 'slug' => 'delete_admin', 'module' => 'Admin'],
            ['name' => 'View Roles', 'slug' => 'view_roles', 'module' => 'Admin'],
            ['name' => 'Create Role', 'slug' => 'create_role', 'module' => 'Admin'],
            ['name' => 'Edit Role', 'slug' => 'edit_role', 'module' => 'Admin'],
            ['name' => 'Delete Role', 'slug' => 'delete_role', 'module' => 'Admin'],
            ['name' => 'View Permissions', 'slug' => 'view_permissions', 'module' => 'Admin'],
            ['name' => 'Create Permission', 'slug' => 'create_permission', 'module' => 'Admin'],
            ['name' => 'Edit Permission', 'slug' => 'edit_permission', 'module' => 'Admin'],
            ['name' => 'Delete Permission', 'slug' => 'delete_permission', 'module' => 'Admin'],

            // Content
            ['name' => 'View Banners', 'slug' => 'view_banners', 'module' => 'Content'],
            ['name' => 'Create Banner', 'slug' => 'create_banner', 'module' => 'Content'],
            ['name' => 'Edit Banner', 'slug' => 'edit_banner', 'module' => 'Content'],
            ['name' => 'Delete Banner', 'slug' => 'delete_banner', 'module' => 'Content'],
            
            ['name' => 'View Blogs', 'slug' => 'view_blogs', 'module' => 'Content'],
            ['name' => 'Create Blog', 'slug' => 'create_blog', 'module' => 'Content'],
            ['name' => 'Edit Blog', 'slug' => 'edit_blog', 'module' => 'Content'],
            ['name' => 'Delete Blog', 'slug' => 'delete_blog', 'module' => 'Content'],

            ['name' => 'View Team Members', 'slug' => 'view_team', 'module' => 'Content'],
            ['name' => 'Create Team Member', 'slug' => 'create_team_member', 'module' => 'Content'],
            ['name' => 'Edit Team Member', 'slug' => 'edit_team_member', 'module' => 'Content'],
            ['name' => 'Delete Team Member', 'slug' => 'delete_team_member', 'module' => 'Content'],

            ['name' => 'View Services', 'slug' => 'view_services', 'module' => 'Content'],
            ['name' => 'Create Service', 'slug' => 'create_service', 'module' => 'Content'],
            ['name' => 'Edit Service', 'slug' => 'edit_service', 'module' => 'Content'],
            ['name' => 'Delete Service', 'slug' => 'delete_service', 'module' => 'Content'],

            ['name' => 'View Missions', 'slug' => 'view_missions', 'module' => 'Content'],
            ['name' => 'Create Mission', 'slug' => 'create_mission', 'module' => 'Content'],
            ['name' => 'Edit Mission', 'slug' => 'edit_mission', 'module' => 'Content'],
            ['name' => 'Delete Mission', 'slug' => 'delete_mission', 'module' => 'Content'],

            ['name' => 'View Mission Titles', 'slug' => 'view_mission_titles', 'module' => 'Content'],
            ['name' => 'Create Mission Title', 'slug' => 'create_mission_title', 'module' => 'Content'],
            ['name' => 'Edit Mission Title', 'slug' => 'edit_mission_title', 'module' => 'Content'],
            ['name' => 'Delete Mission Title', 'slug' => 'delete_mission_title', 'module' => 'Content'],

            ['name' => 'View Visions', 'slug' => 'view_visions', 'module' => 'Content'],
            ['name' => 'Create Vision', 'slug' => 'create_vision', 'module' => 'Content'],
            ['name' => 'Edit Vision', 'slug' => 'edit_vision', 'module' => 'Content'],
            ['name' => 'Delete Vision', 'slug' => 'delete_vision', 'module' => 'Content'],

            ['name' => 'View Vision Titles', 'slug' => 'view_vision_titles', 'module' => 'Content'],
            ['name' => 'Create Vision Title', 'slug' => 'create_vision_title', 'module' => 'Content'],
            ['name' => 'Edit Vision Title', 'slug' => 'edit_vision_title', 'module' => 'Content'],
            ['name' => 'Delete Vision Title', 'slug' => 'delete_vision_title', 'module' => 'Content'],

            ['name' => 'View About Us', 'slug' => 'view_about_us', 'module' => 'Content'],
            ['name' => 'Create About Us', 'slug' => 'create_about_us', 'module' => 'Content'],
            ['name' => 'Edit About Us', 'slug' => 'edit_about_us', 'module' => 'Content'],
            ['name' => 'Delete About Us', 'slug' => 'delete_about_us', 'module' => 'Content'],

            ['name' => 'View About Titles', 'slug' => 'view_about_titles', 'module' => 'Content'],
            ['name' => 'Create About Title', 'slug' => 'create_about_title', 'module' => 'Content'],
            ['name' => 'Edit About Title', 'slug' => 'edit_about_title', 'module' => 'Content'],
            ['name' => 'Delete About Title', 'slug' => 'delete_about_title', 'module' => 'Content'],

            ['name' => 'View Company Info', 'slug' => 'view_company_info', 'module' => 'Content'],
            ['name' => 'Edit Company Info', 'slug' => 'edit_company_info', 'module' => 'Content'],

            // Courses
            ['name' => 'View Course Types', 'slug' => 'view_course_types', 'module' => 'Courses'],
            ['name' => 'Create Course Type', 'slug' => 'create_course_type', 'module' => 'Courses'],
            ['name' => 'Edit Course Type', 'slug' => 'edit_course_type', 'module' => 'Courses'],
            ['name' => 'Delete Course Type', 'slug' => 'delete_course_type', 'module' => 'Courses'],

            ['name' => 'View Rooms', 'slug' => 'view_rooms', 'module' => 'Courses'],
            ['name' => 'Create Room', 'slug' => 'create_room', 'module' => 'Courses'],
            ['name' => 'Edit Room', 'slug' => 'edit_room', 'module' => 'Courses'],
            ['name' => 'Delete Room', 'slug' => 'delete_room', 'module' => 'Courses'],

            ['name' => 'View Courses', 'slug' => 'view_courses', 'module' => 'Courses'],
            ['name' => 'Create Course', 'slug' => 'create_course', 'module' => 'Courses'],
            ['name' => 'Edit Course', 'slug' => 'edit_course', 'module' => 'Courses'],
            ['name' => 'Delete Course', 'slug' => 'delete_course', 'module' => 'Courses'],

            ['name' => 'View Instructors', 'slug' => 'view_instructors', 'module' => 'Courses'],
            ['name' => 'Create Instructor', 'slug' => 'create_instructor', 'module' => 'Courses'],
            ['name' => 'Edit Instructor', 'slug' => 'edit_instructor', 'module' => 'Courses'],
            ['name' => 'Delete Instructor', 'slug' => 'delete_instructor', 'module' => 'Courses'],

            ['name' => 'View Course Instances', 'slug' => 'view_course_instances', 'module' => 'Courses'],
            ['name' => 'Create Course Instance', 'slug' => 'create_course_instance', 'module' => 'Courses'],
            ['name' => 'Edit Course Instance', 'slug' => 'edit_course_instance', 'module' => 'Courses'],
            ['name' => 'Delete Course Instance', 'slug' => 'delete_course_instance', 'module' => 'Courses'],

            ['name' => 'View Program Stages', 'slug' => 'view_program_stages', 'module' => 'Courses'],
            ['name' => 'Create Program Stage', 'slug' => 'create_program_stage', 'module' => 'Courses'],
            ['name' => 'Edit Program Stage', 'slug' => 'edit_program_stage', 'module' => 'Courses'],
            ['name' => 'Toggle Program Stage Status', 'slug' => 'toggle_program_stage_status', 'module' => 'Courses'],
            ['name' => 'Reorder Program Stages', 'slug' => 'reorder_program_stages', 'module' => 'Courses'],

            // CRM
            ['name' => 'View Messages', 'slug' => 'view_messages', 'module' => 'CRM'],
            ['name' => 'Update Message Status', 'slug' => 'update_message_status', 'module' => 'CRM'],
            ['name' => 'View Assigned Messages', 'slug' => 'view_assigned_messages', 'module' => 'CRM'],
        ];

        foreach ($permissionsData as $data) {
            Permission::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        // ============ 2. إنشاء الأدوار ============
        $superAdminRole = Role::updateOrCreate(
            ['slug' => 'super_admin'],
            ['name' => 'Super Admin', 'description' => 'Full system access', 'is_default' => false]
        );

        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Full content & courses management', 'is_default' => true]
        );

        $editorRole = Role::updateOrCreate(
            ['slug' => 'editor'],
            ['name' => 'Editor', 'description' => 'Manage content only', 'is_default' => false]
        );

        // ============ 3. ربط الصلاحيات بالأدوار ============

        // Super Admin: كل الصلاحيات
        $superAdminRole->permissions()->sync(Permission::pluck('id'));

        // Admin: كل الصلاحيات ما عدا system_clear_cache و admin_login و إدارة الأدوار/الصلاحيات
        $adminPermissions = Permission::where('module', '!=', 'System')
            ->whereNotIn('slug', [
                'create_role', 'edit_role', 'delete_role',
                'create_permission', 'edit_permission', 'delete_permission',
                'create_admin', 'edit_admin', 'delete_admin',
                'edit_admin_profiles', // يسمح بتحرير نفسه فقط
            ])->pluck('id');
        $adminRole->permissions()->sync($adminPermissions);

        // Editor: فقط Content + بعض CRM
        $editorPermissions = Permission::whereIn('module', ['Content', 'CRM'])
            ->where('slug', '!=', 'delete_service') // مثال: نمنع الحذف
            ->where('slug', '!=', 'delete_banner')
            ->pluck('id');
        $editorRole->permissions()->sync($editorPermissions);

        // ============ 4. ربط الأدوار بالمديرين ============

        $superAdmin = Admin::where('email', 'MohamedSayed@enskipa.com')->first();
        if ($superAdmin) {
            $superAdmin->roles()->sync([$superAdminRole->id]);
        }

        // يمكنك ربط مديرين آخرين لاحقًا:
        // Admin::find(2)->assignRole('admin');
    }
}