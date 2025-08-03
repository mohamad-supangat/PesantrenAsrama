<?php

namespace HantamKoding\PesantrenAsrama\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $module = 'PesantrenAsrama';

        $categories = [
            [
                'name'        => 'Pesantren',
                'permissions' => [
                    [
                        'name'        => 'manage pesantren asrama',
                        'description' => 'Mengelola Data Asrama',
                    ],

                    [
                        'name'        => 'show student asrama',
                        'description' => 'Melihat data Asrama Siswa',
                    ],

                    [
                        'name'        => 'show student asrama only accommodated',
                        'description' => 'Melihat data Asrama Siswa (Hanya Asrama Yang di tampung)',
                    ],

                    [
                        'name'        => 'assign student asrama',
                        'description' => 'Mengganti Data Asrama Siswa',
                    ],

                    [
                        'name'        => 'melihat kegiatan pesantren',
                        'description' => 'Melihat Kegiatan Pesantren',
                    ],
                    [
                        'name'        => 'mengelola kegiatan pesantren',
                        'description' => 'Mengelola Kegiatan Pesantren',
                    ],

                    [
                        'name'        => 'melihat mengelola kegiatan pesantren sendiri',
                        'description' => 'Melihat / Mengelola Kegiatan Pesantren [Milik Sendiri]',
                    ],

                    [
                        'name'        => 'melihat absensi kegiatan pesantren',
                        'description' => 'Melihat absensi kegiatan pesantren',
                    ],
                    [
                        'name'        => 'menginput absensi kegiatan pesantren',
                        'description' => 'Menginput absensi kegiatan pesantren',
                    ],
                ],
            ],
        ];

        $permission_ids = [];
        foreach ($categories as $category) {
            foreach ($category['permissions'] as $value) {
                $permission = Permission::updateOrCreate(
                    [
                        'name'       => $value['name'],
                        'guard_name' => 'teacher',
                        'module'     => $module,
                    ],
                    [
                        'category'    => $category['name'],
                        'description' => ucfirst(strtolower($value['description'])),
                    ]
                );

                $permission_ids[] = $permission->id;
            }
        }

        Permission::where('module', $module)->whereNotIn('id', $permission_ids)->delete();
    }
}
