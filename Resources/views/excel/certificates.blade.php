<?php

$thead_style = " align='center' style='border: 1px solid #000000; background: #D0CECE; color: #000000; font-weight:bold; height: 20px' valign='center' ";


$example_style = " valign='top' height='40' style='border: 1px solid #000000; background: #E7EAFF; color: #000000' ";

?>

<html>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<table>
    <tr>
        <td colspan="6">
            <h1>{{ $config->title }}</h1>
        </td>
    </tr>
    <tr>
        <td colspan="6">{{ $config->description }}</td>
    </tr>
    <thead>
        <tr>
            @foreach($columns as $column)
            <th {!! $thead_style !!}>{!! (strtoupper($column['title'])) !!}</th>
            @endforeach

            @foreach($categories_columns as $column)
            <th {!! $thead_style !!}>{!! (strtoupper($column['label'])) !!}</th>
            @endforeach
        </tr>
        @if($config->show_example ?? true )
        <tr>
            @foreach($columns as $column)
            <th {!! $example_style !!}>{!! (ucfirst($column['example'] ?? '')) !!}</th>
            @endforeach
        </tr>
        @endif
    </thead>
    <tbody>
        @foreach ($data['pesantrens']->get() as $pesantren)
        <tr>
            @foreach($columns as $column)
            @if($column['key'] == 'description')
            @else
            <td>{{ data_get($pesantren, $column['key'], '') }}</td>
            @endif
            @endforeach

            @foreach($pesantren->certificate_data_array as $column)
            <td>{{ $column->value ?? null }}</td>
            @endforeach

        </tr>
        @endforeach
    </tbody>
</table>

</html>
