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
}
td {
    height: 20px;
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
                    <td width="50%;" style="text-align: right;"><b><i>F-HRD-01</i></b></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="7" style="text-align: center; padding: 20px 0; font-size: 17px;"><b>FORM IZIN</b></td>
    </tr>
    <tr>
        <td style="width: 30%;">Nama Karyawan / Nik</td>
        <td colspan="6">: {{$data->name}} / {{$data->nik}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td colspan="6">: {{$data->jabatan}}</td>
    </tr>
    <tr>
        <td>Departemen</td>
        <td colspan="6">: {{$data->divisi}}</td>
    </tr>
    <tr>
        <td colspan="7">Menyatakan dengan ini,</td>
    </tr>
    @foreach($permission_type as $row)
    <tr>
        <td @if($data->id_permission_type != $row->id) style="text-decoration: line-through;" @endif>{{$loop->index + 1}} . {{$row->type}}</td>
        <td> {{$data->id_permission_type == $row->id ? 'Hari / Tgl' : '...'}}</td>
        <td>{{$data->id_permission_type == $row->id ? $data->from : '...'}}</td>
        <td>{{$data->id_permission_type == $row->id ? $data->to : '...'}}</td>
        <td width="50px" style="text-align: center;">{{$data->id_permission_type == $row->id ? $data->time_from : '...'}}</td>
        <td width="15px" style="text-align: center;">s/d</td>
        <td width="50px" style="text-align: center;">{{$data->id_permission_type == $row->id ? $data->time_to : '...'}}</td>
    </tr>
    @endforeach
    <tr>
        <td colspan="7">Dikarenakan (Poin 1 dan 4) :</td>
    </tr>
    <tr>
        <td colspan="7">
            <table style="padding: 0 0;">
                <tr>
                    <td width="17px;"><div class="border-box">{{$data->ket == 'Sakit' ? 'X' : ''}}</div></td>
                    <td style="padding-left:7px;" width="10%">Sakit</td>
                    <td width="21%"></td>
                    <td width="17px;"><div class="border-box">{{$data->ket == 'Pernikahan' ? 'X' : ''}}</div></td>
                    <td style="padding-left:7px;">Pernikahan</td>
                    <td width="17px;"><div class="border-box">{{$data->ket == 'Dinas Luar Kota' ? 'X' : ''}}</div></td>
                    <td style="width: 33%;padding-left:7px;">Dinas Luar Kota</td>
                </tr>
                <tr>
                    <td><div class="border-box">{{$data->ket == 'Keluarga' ? 'X' : ''}}</div></td>
                    <td style="padding-left:7px;">Keluarga</td>
                    <td></td>
                    <td><div class="border-box">{{$data->ket == 'Check Up' ? 'X' : ''}}</div></td>
                    <td style="padding-left:7px;">Check Up</td>
                    <td><div class="border-box">{{$data->ket == 'Dinas Luar Kantor' ? 'X' : ''}}</div></td>
                    <td style="padding-left:7px;">Dinas Luar Kantor</td>
                </tr>
                <tr>
                    <td valign="middle"><div class="border-box">{{$data->ket == 'Lainnya' ? 'X' : ''}}</div></td>
                    <td valign="middle" style="padding-left:7px;">Lain lain</td>
                    <td valign="top" colspan="5"><p style="text-align: justify;">{{$data->ket == 'Lainnya' ? $data->ket_lainnya : ''}}</p></td>
                </tr>
                <!-- <tr>
                    <td></td>
                    <td style="padding-left:7px;"></td>
                    <td colspan="4"><p></p></td>
                </tr> -->
                <!-- <tr>
                    <td></td>
                    <td colspan="5"><p style="display: inline; left: 50px; position: relative;">______________________</p></td>
                </tr> -->
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="7">
            <table style="text-align: center;">
                <tr>
                    <td width="33%">Dibuat oleh,</td>
                    <td>Mengetahui,</td>
                    <td width="33%">Menyetujui,</td>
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
</table>
</div>
</body>

</html>