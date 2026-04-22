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
            padding: 10px 10px;
            font-size:11px;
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
        <table style="border: 0.2em solid #333;">
            <tr>
                <td colspan="7">
                    <table>
                        <tr>
                            <td width="50%"><img src="{{asset('logo.png')}}" height="50px"></td>
                            <td width="50%;" style="text-align: right;"><b><i>F-HRD-02</i></b></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px 0; font-size: 17px;"><b>FORM CUTI</b></td>
            </tr>
            <tr>
                <td colspan="7">Saya yang bertanda tangan dibawah ini:</td>
            </tr>
            <tr>
                <td style="width: 30%;">Nama / Nik</td>
                <td colspan="6">: {{$data->name}} / {{$data->nik}}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td colspan="6">: {{$data->jabatan}}</td>
            </tr>
            <tr>
                <td colspan="2">Tanggal</td>
                <td>: {{$data->from}} s/d </td>
                <td>{{$data->to}}</td>
                <td>Jumlah</td>
                <td>: {{$data->days}}</td>
                <td>Hari</td>
            </tr>
            <tr>
                <td>Masuk Kembali</td>
                <td colspan="6">: {{$data->date_enter}}</td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td colspan="6">: {{$data->ket}}</td>
            </tr>
            <tr>
                <td colspan="7">Pekerjaan yang sedang dikerjakan saat ini:</td>
            </tr>
            <tr>
                <td>1. </td>
                <td colspan="6">{{$data->work1}}</td>
            </tr>
            <tr>
                <td>2. </td>
                <td colspan="6">{{$data->work2}}</td>
            </tr>
            <tr>
                <td>3. </td>
                <td colspan="6">{{$data->work3}}</td>
            </tr>
            <tr>
                <td>4. </td>
                <td colspan="6">{{$data->work4}}</td>
            </tr>
            <tr>
                <td colspan="7">Selama cuti pekerjaan tersebut akan dikerjakan oleh saudara/i: {{$data->work_replacement}}</td>
            </tr>
            <tr>
                <td colspan="7"></td>
            </tr>
            <tr>
                <td colspan="7" style="border-top: 0.2em solid #333;"></td>
            </tr>
            <tr>
                <td colspan="7">KETERANGAN CUTI</td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center; text-decoration: underline;"><b>Diisi oleh personalia (HRD)</b></td>
            </tr>
            <tr>
                <td colspan="7">
                    <table style="padding: 0 0;">
                        <tr>
                            <td width="17px;">Hak Cuti</td>
                            <td>: ......</td>
                            <td>Hari<td>
                            <td>Disetujui<td>
                            <td><td>
                        </tr>
                        <tr>
                            <td>Telah Ambil</td>
                            <td>: ......</td>
                            <td>Hari<td>
                            <td>Ditahan sampai Tanggal<td>
                            <td>: ......<td>
                        </tr>
                        <tr>
                            <td>Sisa Hak Cuti yang belum diambil</td>
                            <td>: ......</td>
                            <td>Hari<td>
                            <td>Ditolak dengan alasan<td>
                            <td>: ......<td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td><td>
                            <td>......<<td>
                            <td><td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td><td>
                            <td>......<<td>
                            <td><td>
                        </tr>
                        <tr>
                            <td>Diambil Sekarang</td>
                            <td>: ......</td>
                            <td>Hari<td>
                            <td><td>
                            <td><td>
                        </tr>
                        <tr>
                            <td>Sisa Hak Cuti Sekarang</td>
                            <td>: ......</td>
                            <td>Hari<td>
                            <td><td>
                            <td><td>
                        </tr>
                        <tr>
                            <td>Jakarta, {{$data->created_at}}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="7">
                    <table style="text-align: center;">
                        <tr>
                            <td width="33%">Pemohon</td>
                            <td>Mengetahui,</td>
                            <td width="33%">Diketahui Oleh,</td>
                            <td width="33%">Disetujui Oleh,</td>
                        </tr>
                        <tr style="height: 37px; vertical-align: middle;">
                            <td></td>
                            <td>{!! $data->status_atasan == 1 ? '<img src="' . asset('img/approved-1.png') . '" height="70px" class="approved">' : '' !!}</td>
                            <td>{!! $data->status_hr == 1 ? '<img src="' . asset('img/approved-1.png') . '" height="70px" class="approved">' : '' !!}</td>
                            <td></td>
                        </tr>
                        <tr style="vertical-align: bottom;">
                            <td>{{$data->name}}</td>
                            <td>{{$data->atasan}}</td>
                            <td>{{$data->hr}}</td>
                            <td>FM / Direktur</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>