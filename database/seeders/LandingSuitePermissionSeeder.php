<?php

namespace Espgcode\LandingSuite\Database\Seeders;

use Illuminate\Database\Seeder;

class LandingSuitePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Only seed permissions if Spatie Permission is installed
        if (!class_exists(\Spatie\Permission\Models\Permission::class)) {
            return;
        }

        $guard = 'web';

        $permissions = [
            config('landing-suite.permissions.sliders_view', 'landing.sliders.view'),
            config('landing-suite.permissions.sliders_create', 'landing.sliders.create'),
            config('landing-suite.permissions.sliders_update', 'landing.sliders.update'),
            config('landing-suite.permissions.sliders_delete', 'landing.sliders.delete'),
            config('landing-suite.permissions.slides_manage', 'landing.slides.manage'),
        ];

        foreach ($permissions as $perm) {
            if (!$perm) continue;
            \Spatie\Permission\Models\Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => $guard,
            ]);
        }

        // Optional: assign to "Super Admin" role if it exists
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $role = \Spatie\Permission\Models\Role::query()->where('name', 'Super Admin')->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }
    }
}
