<?php

namespace HantamKoding\Pesantren\Exports;

use Carbon\CarbonPeriod;
use HantamKoding\Pesantren\Entities\SchoolClass;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class JournalExport implements WithMultipleSheets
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

        $school_classes = SchoolClass::where(
            [
                'school_year' => $schedule->school_year,
            ]
        );

        foreach (clone $school_classes->where(
            function ($query) {
                if ($this->data['user'] && $this->data['user']->hasAnyPermission(['pesantren confirm jornal class'])) {
                    $query->whereIn('id', $this->data['user']->class_ids);
                }
            }
        )->orderBy('name', 'ASC')->get() as $school_class) {
            $sheets[] = new JournalClassExport($this->config, $school_class, $schedule);
        }

        return $sheets;
    }
}

class JournalClassExport implements FromView, ShouldAutoSize, WithEvents, WithTitle
{
    use RegistersEventListeners;

    protected $config;

    protected $data;

    protected $header;

    protected $schedule;

    protected CarbonPeriod $dateRange;

    public function __construct(object $config, $data, $schedule)
    {
        $this->config = $config;
        $this->data = $data;
        $this->schedule = $schedule;
        $this->columns = [
            [
                'title' => 'NIS',
                'key' => 'student.id_number',
            ],
            [
                'title' => 'Nama',
                'key' => 'student.name',
            ],
            [
                'title' => 'Industri',
                'key' => 'industry.name',
            ],

        ];

        $this->dateRange = CarbonPeriod::create($schedule->start_date, $schedule->end_date);
    }

    public function title(): string
    {
        return $this->data->name;
    }

    public function view(): View
    {

        // grouping kolom untuk bulan dan hari
        $month_ids = [];

        /* dd($months); */
        return view(
            'pesantren::excel.journals',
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
        foreach (range('B', 'C') as $key) {
            $event->sheet->getDelegate()->getColumnDimension($key)->setWidth('30');
        }
        $event->sheet->getStyle('A:Z')->getAlignment()->setWrapText(true);

        $event->sheet->freezePane('D4');
    }
}
