<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Kegiatan Harian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
        integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('assets/pesantren/css/paper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/pesantren/css/custom.css') }}">



    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courgette&display=swap');

        h2 {
            font-family: 'Courgette', cursive;
        }

        body {
            /* font-size: 13px; */
            /* line-height: 20px */
        }

        @page {
            size: A4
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
            background-image: url('{{ asset('assets/pesantren/imgs/masjid.svg') }}');
            background-repeat: repeat;
            background-position: center center;

            background-size: 10cm;
            /* padding: 1.5cm; */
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

<body class="A4">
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
                    <h2>kegiatan pesantren ramadhan <br /> SMK Ma'arif Nu 1 Ajibarang</h2>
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
                                    <th>Tgl. pesantren ramadhan</th>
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
                    <center style="display: none;">
                        <h2>Kegiatan</h2>
                    </center>
                <table class="table-color">
                    <thead>
                        <tr>
                            <th align="center">No.</th>
                            <th>Tgl. Kegiatan</th>
                            <th>Judul</th>
                            <th>Uraian Kegiatan</th>
                            <th>Foto Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student->journals()->accepted()->orderBy('activity_date', 'asc')->orderBy('activity_time', 'asc')->get() as $key => $row)
                            <tr>
                                <td align="center">{{ $key + 1 }}</td>
                                <td nowarp="nowarp">
                                    {{ \Carbon\Carbon::parse($row->activity_date)->translatedFormat('d M. Y') }}
                                    {{ $row->activity_time }}</td>
                                <td>{{ $row->competence }}</td>
                                <td>{{ $row->description }}</td>
                                <td>
                                    @if ($row->photo->url ?? false)
                                        <img src="{{ $row->photo->url }}" style="max-height: 3cm; width: auto;" />
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </p>
            </section>
        @endforeach
    @endforeach
</body>

</html>
<script type="text/javascript">
    window.addEventListener('load', (event) => {
        /* window.print() */
    });
</script>
