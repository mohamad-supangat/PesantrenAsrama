<?php

$thead_style = " align='center' style='border: 1px solid #000000; background: #d0cece; color: #000000; font-weight:bold; height: 20px' valign='center' ";

$example_style = " valign='top' height='40' style='border: 1px solid #000000; background: #e7eaff; color: #000000' ";

?>

<html>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<table>
    <tr>
        <td colspan="6" style="font-size: 20px; height: 40px">{{ $schedule->name }} {{ $school_class->name }}</td>
    </tr>
    <tr>
        <td colspan="6">{{ $config->description }}</td>
    </tr>
    <thead>
        <tr>
            @foreach ($columns as $column)
                <th rowspan="2" {!! $thead_style !!}>{!! strtoupper($column['title']) !!}</th>
            @endforeach
            @foreach ($datecolumns as $month)
                <th colspan="{{ count($month['dates']) }}" {!! $thead_style !!}>{!! strtoupper($month['month']) !!}</th>
            @endforeach
        </tr>
        <tr>
            @foreach ($daterange as $date)
                <th {!! $thead_style !!}>{!! strtoupper($date->translatedformat('d')) !!}</th>
            @endforeach

        </tr>
    </thead>
    <tbody>
        @foreach ($school_class->students()->orderby('id_number', 'asc')->get() as $student)
            @php
                $pesantrens = $student
                    ->pesantrens()
                    ->with(['industry', 'student'])
                    ->orderby('start_date', 'asc')
                    ->get();
            @endphp
            @foreach ($pesantrens as $pesantren)
                <tr>
                    @foreach ($columns as $column)
                        <td>{{ data_get($pesantren, $column['key'], '') }}</td>
                    @endforeach
                    @foreach ($daterange as $date)
                        @php
                            $attendence = $pesantren->attendences()->accepted()->where('date', $date)->first();
                        @endphp

                        @if (!$attendence)
                            <td></td>
                        @else
                            @if ($attendence->type == 'berangkat')
                                <td align="center">✓</td>
                            @elseif($attendence->type == 'ijin')
                                <td align="center">i</td>
                            @elseif($attendence->type == 'sakit')
                                <td align="center">s</td>
                            @elseif($attendence->type == 'lain - lain')
                                <td align="center">o</td>
                            @else
                                <td align="center">{{ $attendence->type }}
                                    {{ $attendence->menstruation ? ' (h)' : '' }}</td>
                            @endif
                        @endif
                    @endforeach
                </tr>
            @endforeach

            @if (count($pesantrens) === 0)
                <tr>
                    <td style="color: red">
                        {{ $student->id_number }}
                    </td>
                    <td style="color: red">
                        {{ $student->name }}
                    </td>
                    <td style="color: red">
                        ( belum pernah pesantren )
                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>

</html>
