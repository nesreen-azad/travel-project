<?php

namespace Database\Seeders;

use App\Enums\Permission;
use App\Models\Permission as ModelsPermission;
use Illuminate\Database\Seeder;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name'=>Permission::VIEW_FLIGHT,
                'display_en'=>'view flights',
                'display_ar'=>'مشاهدةالرحلات',
                'description_en'=>'available to view all flight only,without booking',
                'description_ar'=>'السماح بمتابعة جميع الرحلات فقط و دون  حجز !',
            ],
            [
                'name'=>Permission::MANAGE_USER,
                'display_en'=>'user manage',
                'display_ar'=>'إدارة المستخمين',
                'description_en'=>'available to manage all users,[add user, change user status, delete ..] ',
                'description_ar'=>'السماح بإدارة المستخدمين بما في ذلك :إضافة مستخدم و تعليق نشاط مستخدم و الحذف ...',
            ],
            [
                'name'=>Permission::MANAGE_PASSENGER_TICKET,
                'display_en'=>'manage passengers & tictets',
                'display_ar'=>'إدارة المسافرين والتذاكر',
                'description_en'=>'available to add passengers and update ,delete passengers ,and book tickets with all permiisions like delete or update tickes',
                'description_ar'=>'السماح بإضافة مسافرين وحجز التذاكر لهم ويتضمن سماحيات اخرى :حذف وتعديل مسافرين وحذف وتعديل التذاكر',
            ],
            [
                'name'=>Permission::MANAGE_FLIGHT_AIRPORT,
                'display_en'=>'manage flights',
                'display_ar'=>'إدارة الرحلات',
                'description_en'=>'available to manage flights ,airports ,airlines ,planes . with all permissions: add ,update ,delete ',
                'description_ar'=>'السماح إدارة كل من :الرحلات , المطارات , الخطوط الجوية والطائرات . مع كل الصلاحيات : إضافة , تعديل , حذف ',
            ]
        ];

        foreach($permissions as $permission){
            ModelsPermission::create($permission);
        }


    }
}
