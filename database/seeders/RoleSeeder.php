<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'مدير النظام',
                'description' => 'صلاحيات كاملة على النظام',
            ],
            [
                'name' => 'doctor',
                'display_name' => 'طبيب',
                'description' => 'طبيب جراحة عظام',
            ],
            [
                'name' => 'nurse',
                'display_name' => 'ممرض',
                'description' => 'فريق التمريض',
            ],
            [
                'name' => 'receptionist',
                'display_name' => 'موظف استقبال',
                'description' => 'موظف الاستقبال وحجز المواعيد',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
