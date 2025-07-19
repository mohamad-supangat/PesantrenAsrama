<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Absensi Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
        integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap-grid.min.css"
        type="text/css" title="no title" charset="utf-8">
    <link rel="stylesheet" href="{{ asset('assets/pesantren/css/paper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/pesantren/css/custom.css') }}">



    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courgette&display=swap');

        body {
            font-size: 12px;
            line-height: 16px;
        }

        h2 {
            font-family: 'Courgette', cursive;
        }

        @page {
            size: A4 landscape
        }

        #header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #header #logo {
            height: 80px;
            width: auto;
        }

        #background {
            text-align: center;
            position: absolute;
            z-index: 0;
            top: 30%;
            left: 0;
            right: 0;
            /* margin: auto; */
            opacity: 0.8;
            background: white;
            display: block;
            color: yellow;
        }

        .sheet {
            display: block;
            position: relative;
            /* padding: 1.5cm; */
            background-image: url('{{ asset('assets/pesantren/imgs/masjid.svg') }}');
            background-repeat: repeat;
            background-position: center center;

            background-size: 10cm;
        }

        #content {
            position: absolute;
            /* width: 100%; */

            right: 30px;
            left: 30px;
            z-index: 1;
        }

        #bg-text {
            color: lightgrey;
            font-size: 180px;
            font-weight: bold;
            transform: rotate(310deg);
            -webkit-transform: rotate(310deg);
        }

        table.header-information th,
        table.header-information td {
            text-align: left;
            vertical-align: top;
        }
    </style>
</head>

<body class="A4 landscape">
    <div class="no-print">
        <center>
            <p>Gunakan google chrome</p>
            <button class="btn" onclick="window.print()">
                Cetak Dokumen / Download PDF
            </button>
        </center>
    </div>

    @foreach ($pesantrens as $pesantren)
        @foreach ($pesantren['students'] as $student)
            <section class="sheet">
                <center>
                    <h2>Absensi Harian {{ $student->schedule->name }} <br /> {{ $settings->school_name }}</h2>
                </center>
                <p>
                    Tgl. Cetak : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    <hr />
                <table class="header-information">
                    <tr>
                        <td style="width: 40%;">
                            <table>
                                <tr>
                                    <th>NIS</th>
                                    <th>:</th>
                                    <td> {{ $student->student->id_number }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>:</th>

                                    <td> {{ $student->student->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <th>:</th>

                                    <td> {{ $student->class->name }} ({{ $student->class->school_year }})</td>
                                </tr>
                                <tr>
                                    <th>Tgl. Pesantren</th>
                                    <th>:</th>

                                    <td>


                                        {{ \Carbon\Carbon::parse($student->start_date)->translatedFormat('d M Y') }}
                                        s.d.
                                        {{ \Carbon\Carbon::parse($student->end_date)->translatedFormat('d M Y') }}

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <hr />
                </p>

                <p>
                <table class="table-color" border="1">
                    <thead>
                        <tr>
                            <th rowspan="2" align="center">No.</th>
                            <th rowspan="2">Tgl</th>
                            <th rowspan="2" align="center">Absen</th>
                            @foreach ($student->headerBooleanItems as $row)
                                <th colspan="{{ isset($row['childs']) ? count($row['childs']) : 1 }}"
                                    rowspan="{{ isset($row['childs']) ? 1 : 2 }}" align="center">
                                    {{ $row['label'] }}</th>
                            @endforeach
                            <th rowspan="2">Ket.</th>
                        </tr>
                        <tr>
                            @foreach ($student->headerBooleanItems as $item)
                                @if (isset($item['childs']))
                                    @foreach ($item['childs'] as $row)
                                        <th colspan="1" align="center">{{ $row['label'] }}</th>
                                    @endforeach
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $dateRange = \Carbon\CarbonPeriod::create($student->schedule->start_date, $student->schedule->end_date);
                        @endphp
                        {{-- lakukan loping tanggal sesuai dnegan range jadwal  --}}
                        @foreach ($dateRange as $dateNumber => $date)
                            <tr>
                                <td align="center">{{ $dateNumber + 1 }}</td>
                                <td>{{ $date->translatedFormat('d M. Y') }}</td>

                                @php
                                    $row = $student
                                        ->attendences()
                                        ->where('date', $date)
                                        ->accepted()
                                        ->first();
                                @endphp
                                @if (!$row)
                                @else
                                    <td align="center">{{ $row->type }} {{ $row->menstruation ? ' (H)' : '' }}</td>

                                    @foreach ($student->headerBooleanItems as $item)
                                        @if (isset($item['childs']))
                                            @foreach ($item['childs'] as $child)
                                                <td colspan="1" align="center">
                                                    {{ $row->getBooleanValue($child['key']) ? '✓' : null }}</td>
                                            @endforeach
                                        @else
                                            <td colspan="1" align="center">
                                                {{ $row->getBooleanValue($item['key']) ? '✓' : null }}</td>
                                        @endif
                                    @endforeach

                                    <td>{{ $row->description }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </p>

                <div class="row">
                    <div class="col-5">
                        <center>
                            <h2>Kegiatan Tadarus Al-Quran</h2>
                        </center>
                        <table class="table-color" border="1">
                            <thead>
                                <tr>
                                    <th rowspan="2" align="center">No.</th>
                                    <th rowspan="2" nowrap="nowrap">Tgl</th>
                                    <th rowspan="2">Surah</th>
                                    <th rowspan="2">Ayat</th>
                                    <th rowspan="2">Tempat</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- loop tadarus alquran --}}
                                @php
                                    $rows = $student
                                        ->getAttendenceActivity('tadarus_alquran')
                                        ->accepted()
                                        ->orderBy('date', 'asc')
                                        ->get();
                                @endphp
                                @foreach ($rows as $key => $row)
                                    <tr>
                                        <td align="center">{{ $key + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($row->date)->translatedFormat('d M. Y') }}</td>
                                        <td>{{ $row->string_details->tadarus_alquran->details->surat ?? null }}</td>
                                        <td>{{ $row->string_details->tadarus_alquran->details->ayat ?? null }}</td>
                                        <td>{{ ucwords($row->string_details->tadarus_alquran->details->tempat ?? null) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-7">
                        <center>
                            <h2>Kultum Subuh</h2>
                        </center>
                        <table class="table-color" border="1">
                            <thead>
                                <tr>
                                    <th rowspan="2" align="center">No.</th>
                                    <th rowspan="2">Tgl</th>
                                    <th rowspan="2">Masjid</th>
                                    <th rowspan="2">Nama Ustadz</th>
                                    <th rowspan="2">Materi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $rows = $student
                                        ->getAttendenceActivity('kultum_subuh')
                                        ->orderBy('date', 'asc')
                                        ->accepted()
                                        ->get();
                                @endphp
                                @foreach ($rows as $key => $row)
                                    <tr>
                                        <td align="center">{{ $key + 1 }}</td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($row->date)->translatedFormat('d M. Y') }}</td>
                                        <td>{{ ucwords($row->string_details->kultum_subuh->details->nama_masjid ?? null) }}
                                        </td>
                                        <td>{{ $row->string_details->kultum_subuh->details->nama_ustadz ?? null }}</td>

                                        <td>{{ $row->string_details->kultum_subuh->details->materi ?? null }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="col-12">
                        <center>
                            <h2>Kegiatan Shalat Jumat</h2>
                        </center>
                        <table class="table-color" border="1">
                            <thead>
                                <tr>
                                    <th rowspan="2" align="center">No.</th>
                                    <th rowspan="2">Tgl</th>
                                    <th rowspan="2">Imam</th>
                                    <th rowspan="2">Khatib</th>
                                    <th rowspan="2">Masjid</th>
                                    <th rowspan="2">Materi Ceramah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $rows = $student
                                        ->getAttendenceActivity('shalat_jumat')
                                        ->orderBy('date', 'asc')
                                        ->accepted()
                                        ->get();
                                @endphp
                                @foreach ($rows as $key => $row)
                                    <tr>
                                        <td align="center">{{ $key + 1 }}</td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($row->date)->translatedFormat('d M. Y') }}</td>
                                        <td>{{ $row->string_details->shalat_jumat->details->nama_imam ?? null }}</td>
                                        <td>{{ $row->string_details->shalat_jumat->details->nama_khatib ?? null }}
                                        </td>

                                        <td>{{ ucwords($row->string_details->shalat_jumat->details->nama_masjib ?? null) }}
                                        </td>

                                        <td>{{ $row->string_details->shalat_jumat->details->materi_ceramah ?? null }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endforeach
    @endforeach
</body>

</html>
