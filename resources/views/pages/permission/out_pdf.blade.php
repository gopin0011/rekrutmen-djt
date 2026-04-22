<html>
<head>
    <style>
        body{
            font-family:'Arial';
            color:#333;
            text-align:left;
            /* top: 75px; */
            position: relative;
            /* background-color: #ccc; */
        }

        .container{
            max-width: 250mm;
            margin:15px 15px;
            /* padding:40px; */
            /* width:750px; */
            height:auto;
            background-color:#fff;
        }
        table {
            width: 100%;
            font-size:11px;
            position: static;
            border-collapse: collapse;
        }
        td {
            height: 20px;
            padding: 10px 10px;
        }
        .border-box {
            width: 14px;
            height: 14px;
            border: 1px solid #000;
            padding: 1.7px 2.3px;
            box-sizing: border-box;
        }
        .approved {
            transform: rotate(-0deg);
        }
        @page {
        size: A4;
        margin: 0;
        }
        @media print {
        html, body {
            /* width: 210mm;
            height: 297mm;  */
            top: 0;
        }
        table {
            font-size:7.5px;
            }
        td {
            height: 18px;
            }
            img {
                height: 30px;
            }
        /* ... the rest of the rules ... */
        }
    </style>
</head>
<body>
    <div class="container">
        <table>
            <tr>
                <td colspan="4">
                    <table>
                        <tr>
                            <td width="50%"><img src="{{asset('logo.png')}}" height="50px"></td>
                            <td width="50%;" style="text-align: right;"><b><i>F-HRD-01.1</i></b></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="border-top: 0.2em solid #333; text-align: center; padding: 20px 0;"><b style="font-size: 17px;">SURAT IZIN KELUAR</b></td>
            </tr>
            <tr>
                <td style="width: 17%;">NIK</td>
                <td colspan="3">: {{$data->nik}}</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td colspan="3">: {{$data->name}}</td>
            </tr>
            <tr>
                <td>Bagian/Divisi</td>
                <td>: {{$data->divisi}}</td>
                <td style="width: 15%;">Hari/Tanggal</td>
                <td style="width: 17%;">: {{$data->from}}</td>
            </tr>
            <tr>
                <td colspan="4" style="padding: 0 0;">
                    <table style="width: 100%; margin: 0 auto;">
                        <tr>
                            <td align="center" style="border: 0.1em solid #333;">Tujuan Meninggalkan Tempat Kerja</td>
                            <td align="center" width="15%" style="border: 0.1em solid #333;">Jam Keluar</td>
                            <td align="center" width="15%" style="border: 0.1em solid #333;">Jam Masuk</td>
                        </tr>
                        <tr style="height: 75px !important; vertical-align: top;">
                            <td style="border: 0.1em solid #333;">{{$data->ket}}</td>
                            <td style="border: 0.1em solid #333;">{{$data->time_from}}</td>
                            <td style="border: 0.1em solid #333;">{{$data->time_to}}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <table style="text-align: center;">
                        <tr>
                            <td width="33%">Pemohon,</td>
                            <td>Menyetujui,</td>
                            <td width="33%">Mengetahui,</td>
                        </tr>
                        <tr style="height: 37px; vertical-align: middle;">
                            <td></td>
                            <td>{!! $data->status_atasan == 1 ? '<img src="' . asset('img/approved-1.png') . '" height="70px" class="approved">' : '' !!}</td>
                            <td>{!! $data->status_hr == 1 ? '<img src="' . asset('img/approved-1.png') . '" height="70px" class="approved">' : '' !!}</td>
                        </tr>
                        <tr style="vertical-align: bottom;">
                            <td>{{$data->name}}</td>
                            <td>{{$data->atasan}}</td>
                            <td>{{$data->hr}}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="4"><small><i>NB: Karyawan dilarang keluar/meninggalkan tempat kerja tanpa membawa surat izin!</i></small></td>
            </tr>
        </table>
    </div>
</body>

</html>