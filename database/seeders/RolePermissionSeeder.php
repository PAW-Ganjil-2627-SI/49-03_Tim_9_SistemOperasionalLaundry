<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;


class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            'pelanggan'=>[
                'data'=>['view','create','update','delete'],
            ],

        ];
        foreach($modules as $module => $features){
            foreach($features as $feature => $actions){
                foreach($actions as $action){
                    Permmission::updateOrCreate(
                        ['key'=> "{$module}.{$feature}.{$action}"],
                        [
                            'module' =>$module,
                            'feature' =>$feature,
                            'action' =>$action,
                            'label' =>ucfirst($action) . " Data Pelanggan",
                        ]
                    );
                }
            }
        }
                $roles = [

            'admin' => Permission::pluck('key')->all(),
            

            'kasir' => [
                'pelanggan.data.view', 
                'pelanggan.data.create'
            ],
        ];
        foreach ($roles as $name => $keys) {
            $role = Role::updateOrCreate(
                ['name' => $name],
                ['label' => ucfirst($name)]
            );
            $role->permissions()->sync(Permission::whereIn('key', $keys)->pluck('id'));
        }
    }
}
