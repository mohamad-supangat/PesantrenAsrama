<?php

$rows = [
    [
        'key' => 'pesantren.student.dashboard',
        'title' => 'Dashboard Pesantren Siswa',
        'child' => [
            [
                'key' => 'pesantren.student.attendences',
                'title' => 'Pengisian Absensi Pesantren',
                'route' => false,
            ],
            [
                'key' => 'pesantren.student.imsak',
                'title' => 'Jadwal Imsakiyah Ramadhan',
                'route' => false,
            ],
            [
                'key' => 'pesantren.student.journals',
                'title' => 'Pengisian Jurnal Kegiatan Pesantren',
                'route' => false,
            ],
            [
                'key' => 'pesantren.student.select.schedule',
                'title' => 'Pilih Jadwal Pesantren',
                'route' => false,
            ],
        ],
    ],
];

createBreadcrumbs($rows);
