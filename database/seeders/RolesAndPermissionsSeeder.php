<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $createSchool = Permission::firstOrCreate(['name' => 'CREATE SCHOOL', 'guard_name' => 'admin']);
        $viewSchools = Permission::firstOrCreate(['name' => 'VIEW SCHOOLS', 'guard_name' => 'admin']);
        $updateSchools = Permission::firstOrCreate(['name' => 'UPDATE SCHOOLS', 'guard_name' => 'admin']);

        $createBranch = Permission::firstOrCreate(['name' => 'CREATE BRANCH', 'guard_name' => 'admin']);
        $viewBranches = Permission::firstOrCreate(['name' => 'VIEW BRANCHES', 'guard_name' => 'admin']);
        $updateBranches = Permission::firstOrCreate(['name' => 'UPDATE BRANCHES', 'guard_name' => 'admin']);

        $createStaff = Permission::firstOrCreate(['name' => 'CREATE STAFF', 'guard_name' => 'admin']);
        $viewStaff = Permission::firstOrCreate(['name' => 'VIEW STAFF', 'guard_name' => 'admin']);
        $updateStaff = Permission::firstOrCreate(['name' => 'UPDATE STAFF', 'guard_name' => 'admin']);

        $createStudents = Permission::firstOrCreate(['name' => 'CREATE STUDENTS', 'guard_name' => 'admin']);
        $viewStudents = Permission::firstOrCreate(['name' => 'VIEW STUDENTS', 'guard_name' => 'admin']);
        $updateStudents = Permission::firstOrCreate(['name' => 'UPDATE STUDENTS', 'guard_name' => 'admin']);

        $createClasses = Permission::firstOrCreate(['name' => 'CREATE CLASSES', 'guard_name' => 'admin']);
        $viewClasses = Permission::firstOrCreate(['name' => 'VIEW CLASSES', 'guard_name' => 'admin']);
        $updateClasses = Permission::firstOrCreate(['name' => 'UPDATE CLASSES', 'guard_name' => 'admin']);

        $markAttendance = Permission::firstOrCreate(['name' => 'MARK ATTENDANCE', 'guard_name' => 'admin']);
        $viewAttendance = Permission::firstOrCreate(['name' => 'VIEW ATTENDANCE', 'guard_name' => 'admin']);

        $manageSettings = Permission::firstOrCreate(['name' => 'MANAGE SYSTEM SETTINGS', 'guard_name' => 'admin']);

        $superAdmin = Role::firstOrCreate(['name' => 'SUPER ADMIN', 'guard_name' => 'admin']);
        $hqIT = Role::firstOrCreate(['name' => 'HQ IT ADMIN', 'guard_name' => 'admin']);
        $hqSupport = Role::firstOrCreate(['name' => 'HQ SUPPORT STAFF', 'guard_name' => 'admin']);
        $schoolAdmin = Role::firstOrCreate(['name' => 'SCHOOL ADMIN', 'guard_name' => 'admin']);
        $branchAdmin = Role::firstOrCreate(['name' => 'BRANCH ADMIN', 'guard_name' => 'admin']);
        $tutor = Role::firstOrCreate(['name' => 'TUTOR', 'guard_name' => 'admin']);
        $supportStaff = Role::firstOrCreate(['name' => 'SUPPORT STAFF', 'guard_name' => 'admin']);

        $superAdmin->givePermissionTo(Permission::all());
        $hqIT->givePermissionTo([$manageSettings]);
        $hqSupport->givePermissionTo([$viewSchools, $viewBranches, $viewStaff, $viewStudents]);

        $schoolAdmin->givePermissionTo([
            $createBranch, $viewBranches, $updateBranches,
            $createStaff, $viewStaff, $updateStaff,
            $createStudents, $viewStudents, $updateStudents,
            $createClasses, $viewClasses, $updateClasses,
            $viewAttendance
        ]);

        $branchAdmin->givePermissionTo([
            $viewStaff, $viewStudents,
            $createClasses, $viewClasses, $updateClasses,
            $viewAttendance
        ]);

        $tutor->givePermissionTo([$markAttendance, $viewAttendance]);

        $supportStaff->givePermissionTo([$markAttendance, $viewAttendance]);
    }
}
