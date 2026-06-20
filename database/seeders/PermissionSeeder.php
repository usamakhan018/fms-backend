<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $models = [
            "Permission",
            "Role",
            "User",
            "RoomType",
        ];

        $abilities = ["create", "access", "update", "delete"];

        foreach ($models as $model) {
            foreach ($abilities as $ability) {
                Permission::create(['name' => "$model $ability", 'guard_name' => 'web']);
            }
        }
    }
}
