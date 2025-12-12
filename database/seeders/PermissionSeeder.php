<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'view_dashboard', 'display_name' => 'عرض لوحة التحكم', 'group' => 'dashboard'],
            
            ['name' => 'view_patients', 'display_name' => 'عرض المرضى', 'group' => 'patients'],
            ['name' => 'create_patients', 'display_name' => 'إضافة مريض', 'group' => 'patients'],
            ['name' => 'edit_patients', 'display_name' => 'تعديل مريض', 'group' => 'patients'],
            ['name' => 'delete_patients', 'display_name' => 'حذف مريض', 'group' => 'patients'],
            
            ['name' => 'view_appointments', 'display_name' => 'عرض المواعيد', 'group' => 'appointments'],
            ['name' => 'create_appointments', 'display_name' => 'إضافة موعد', 'group' => 'appointments'],
            ['name' => 'edit_appointments', 'display_name' => 'تعديل موعد', 'group' => 'appointments'],
            ['name' => 'cancel_appointments', 'display_name' => 'إلغاء موعد', 'group' => 'appointments'],
            
            ['name' => 'view_surgeries', 'display_name' => 'عرض العمليات', 'group' => 'surgeries'],
            ['name' => 'create_surgeries', 'display_name' => 'إضافة عملية', 'group' => 'surgeries'],
            ['name' => 'edit_surgeries', 'display_name' => 'تعديل عملية', 'group' => 'surgeries'],
            ['name' => 'delete_surgeries', 'display_name' => 'حذف عملية', 'group' => 'surgeries'],
            
            ['name' => 'view_invoices', 'display_name' => 'عرض الفواتير', 'group' => 'invoices'],
            ['name' => 'create_invoices', 'display_name' => 'إضافة فاتورة', 'group' => 'invoices'],
            ['name' => 'edit_invoices', 'display_name' => 'تعديل فاتورة', 'group' => 'invoices'],
            ['name' => 'delete_invoices', 'display_name' => 'حذف فاتورة', 'group' => 'invoices'],
            ['name' => 'add_payments', 'display_name' => 'إضافة دفعة', 'group' => 'invoices'],
            
            ['name' => 'view_reports', 'display_name' => 'عرض التقارير', 'group' => 'reports'],
            ['name' => 'export_reports', 'display_name' => 'تصدير التقارير', 'group' => 'reports'],
            
            ['name' => 'view_doctors', 'display_name' => 'عرض الأطباء', 'group' => 'doctors'],
            ['name' => 'manage_doctors', 'display_name' => 'إدارة الأطباء', 'group' => 'doctors'],
            
            ['name' => 'manage_users', 'display_name' => 'إدارة المستخدمين', 'group' => 'users'],
            ['name' => 'manage_roles', 'display_name' => 'إدارة الصلاحيات', 'group' => 'users'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        $adminRole = Role::where('name', 'admin')->first();
        $adminRole->permissions()->attach(Permission::all());

        $doctorRole = Role::where('name', 'doctor')->first();
        $doctorRole->permissions()->attach(
            Permission::whereIn('name', [
                'view_dashboard',
                'view_patients', 'edit_patients',
                'view_appointments', 'edit_appointments',
                'view_surgeries', 'create_surgeries', 'edit_surgeries',
                'view_invoices',
            ])->get()
        );

        $nurseRole = Role::where('name', 'nurse')->first();
        $nurseRole->permissions()->attach(
            Permission::whereIn('name', [
                'view_dashboard',
                'view_patients',
                'view_appointments',
                'view_surgeries',
            ])->get()
        );

        $receptionistRole = Role::where('name', 'receptionist')->first();
        $receptionistRole->permissions()->attach(
            Permission::whereIn('name', [
                'view_dashboard',
                'view_patients', 'create_patients', 'edit_patients',
                'view_appointments', 'create_appointments', 'edit_appointments', 'cancel_appointments',
                'view_invoices', 'create_invoices', 'add_payments',
            ])->get()
        );
    }
}
