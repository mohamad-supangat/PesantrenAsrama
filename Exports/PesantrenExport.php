<?php

namespace HantamKoding\Pesantren\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class PesantrenExport implements WithMultipleSheets
{
    use Exportable;

    protected $config;

    protected $data;

    public function __construct(object $config, $data)
    {
        $this->config = $config;
        $this->data = $data;
    }

    public function sheets(): array
    {
        $schedule = $this->data['schedule'];
        $sheets = [];

        foreach (clone $schedule->classes()->orderBy('name', 'ASC')->get() as $school_class) {
            $sheets[] = new PesantrenClassExport($this->config, $school_class, $schedule);
        }

        return $sheets;
    }
}

class PesantrenClassExport implements FromView, WithEvents, WithTitle
{
    use RegistersEventListeners;

    protected $config;

    protected $data;

    protected $header;

    protected $schedule;

    public function __construct(object $config, $data, $schedule)
    {
        $this->config = $config;
        $this->data = $data;
        $this->schedule = $schedule;
        $this->columns = [
            [
                'title' => 'Keterangan',
                'key' => 'description',
            ],
            [
                'title' => 'NIS',
                'key' => 'student.id_number',
            ],
            [
                'title' => 'NAMA',
                'key' => 'student.name',
            ],
            [
                'title' => 'kelas',
                'key' => 'class.name',
            ],
            [
                'title' => 'Jurusan',
                'key' => 'major.name',
            ],
            [
                'title' => 'tahun ajaran',
                'key' => 'class.school_year',
            ],
            [
                'title' => 'Guru Pembimbing',
                'key' => 'supervisor.name',
            ],
            [
                'title' => 'nama dudi',
                'key' => 'industry.name',
            ],
            [
                'title' => 'Pembimbing Industri',
                'key' => 'industry_mentor',
            ],

            [
                'title' => 'Bidang Kerja',
                'key' => 'industry.field_of_work',
            ],
            [
                'title' => 'No. Hp dudi',
                'key' => 'industry.phone_number',
            ],
            [
                'title' => 'Alamat',
                'key' => 'address',
            ],

            [
                'title' => 'Tgl. mulai',
                'key' => 'start_date',
            ],
            [
                'title' => 'Tgl. Selesai',
                'key' => 'end_date',
            ],

            [
                'title' => 'Status',
                'key' => 'state',
            ],

            // [
            //     'title' => 'Rekap absensi harian siswa',
            //     'key' => 'attendence_report',
            // ],

        ];
    }

    public function title(): string
    {
        return $this->data->name;
    }

    public function view(): View
    {
        /* dd($this->data); */
        return view(
            'Pesantren::excel.pesantrens',
            [
                'config' => $this->config,
                'school_class' => $this->data,
                'schedule' => $this->schedule,
                'columns' => (object) $this->columns,
            ]
        );
    }

    public static function afterSheet($event)
    {
        foreach (range('A', 'T') as $key) {
            $event->sheet->getDelegate()->getColumnDimension($key)->setWidth('30');
        }
        $event->sheet->getStyle('A:Z')->getAlignment()->setWrapText(true);
    }
}
