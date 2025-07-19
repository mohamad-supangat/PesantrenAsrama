<?php

$thead_style = " align='center' style='border: 1px solid #000000; background: #D0CECE; color: #000000; font-weight:bold; height: 20px' valign='center' ";

$example_style = " valign='top' height='40' style='border: 1px solid #000000; background: #E7EAFF; color: #000000' ";

?>

<html>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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
                <th {!! $thead_style !!}>{!! strtoupper($column['title']) !!}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($school_class->students()->orderBy('id_number', 'asc')->get()
    as $student)
            @php
                $pesantrens = $student
                    ->pesantrens()
                    ->with(['industry', 'student'])
                    ->orderBy('start_date', 'asc')
                    ->get();
            @endphp
            @foreach ($pesantrens as $pesantren)
                <tr>
                    @foreach ($columns as $column)
                        <td>{{ data_get($pesantren, $column['key'], '') }}</td>
                    @endforeach
                    @php
                        $journals = $pesantren
                            ->journals()
                            ->orderBy('activity_date', 'asc')
                            ->orderBy('activity_time', 'asc')
                            ->get();
                    @endphp
                    @foreach ($journals as $journal)
                        <td>
                            {{ $journal->activity_date->translatedFormat('d M. Y') }} {{ $journal->activity_time }}

                            <br />
                            {{ $journal->competence }}

                            <br />
                            <br />
                            {{ $journal->description }}

                        </td>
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
                        ( belum pernah Pesantren )
                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>

</html>
