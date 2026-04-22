<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak SPL</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family:'Arial';
            color:#333;
            text-align:left;
            font-size:6.7px;
            /* margin: 0px; */
        }
        .container{
            margin:0 auto;
            margin-top:35px;
            /* padding:40px; */
            /* width:750px; */
            height:auto;
            background-color:#fff;
        }
        caption{
            /* font-size:20px; */
            margin-bottom:15px;
        }
        table{
            
            width:100%;
        }
        .table{
            border:0px solid #333;
            border-collapse:collapse;
            margin:0 auto;
            width:98.5%;
        }
        th{
            padding:3px;
            border:1px solid #cccccc;  
            /* font-size: 10pt; */
            background-color: #cccccc;
        }
        
        tr{
            /* padding:3px;  
            font-size: 10pt; */
        }

        td {
            /* padding:3px;
            font-size: 10pt; */
        }

        h4, p{
            margin:0px;
            
        }
        /* table{
            border: 0px;
            margin-left: 1cm;
            margin-right: 2cm;
        } */
        
        tbody{
            text-align: center;
        }

        .page-break {
            page-break-after: always;
        }
        @page { margin: 10px auto; }

        /* @page { margin: 100px 20px 20px 20px; } */
        /* header { position: fixed; top: -50px; left: 0px; right: 20px; height: 50px; } */
        p { page-break-after: always;line-height:15pt }
        p:last-child { page-break-after: never; }

        @media print{@page {size: landscape}}
    </style>
</head>
<body>
    <header>
        <table class="table">
            <tr>
                <td style="text-align: left"><strong>SURAT PERINTAH LEMBUR</strong></td>
                <td style="text-align: right"><img src="{{asset('logo.png')}}" height="50px"></td>
            </tr>
            
        </table>
    </header>
    <table class="table">
        <thead>
            <tr>
                <td colspan="16">
                    <table>
                        <tr>
                            <td style="text-align: left;">Tanggal SPL    : <strong>{{ \Carbon\Carbon::parse($overtime->created_at)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('j F Y') }}</strong></td>
                            <td style="text-align: right;">Departemen/Divisi   : <strong>{{ $overtime->bisnis }}/{{ $overtime->divisi }}</strong></td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Nomor SPL    : <strong>{{ $overtime->nomor }}</strong></td>
                            <td style="text-align: right;">Waktu Lembur    : <strong>{{ $overtime->waktu }}</strong></td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Tanggal Lembur   : <strong>{{ \Carbon\Carbon::parse($overtime->tanggalspl)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l, j F Y') }}</strong></td>
                            <td style="text-align: right;">Shift    : <strong>{{ $overtime->shift }}</strong></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <th rowspan="2" style="width: 11px;">No</th>
                <th rowspan="2" style="width: 30px;">NIK</th>
                <th rowspan="2" style="width: 110px;">Nama</th>
                <th rowspan="2" style="width: 81px;">Jabatan</th>
                <th rowspan="2">Pekerjaan</th>
                <th rowspan="2" style="width: 30px;">SPK</th>
                <th rowspan="2" style="width: 70px;">No. SPK</th>
                <th colspan="3">{{$tglSplSebelumnya['2hari']}}</th>
                <th colspan="3">{{$tglSplSebelumnya['1hari']}}</th>
                <th colspan="2">Jam Lembur</th>
                <th >Total Jam</th>
                <!-- <th >Berakhir</th> -->
                <!-- <th >Lembur</th> -->
            </tr>
            <tr>
                <!-- <th >NIK</th> -->
                <!-- <th >Nama</th> -->
                <!-- <th >Jabatan</th> -->
                <!-- <th >Pekerjaan</th> -->
                <!-- <th >SPK</th> -->
                <!-- <th >No. SPK</th> -->
                <th style="width: 147px;">Uraian Produk</th>
                <th style="width: 15px;">Hasil</th>
                <th style="width: 15px;">Persen</th>
                <th style="width: 147px;">Uraian Produk</th>
                <th style="width: 15px;">Hasil</th>
                <th style="width: 15px;">Persen</th>
                <th style="width: 31px;">Mulai</th>
                <th style="width: 31px;">Berakhir</th>
                <th style="width: 23px;">Lembur</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detail as $row)
            <tr style="{{intdiv(($row->total),60) < 3 ? 'font-weight: bold;' : ''}}">
                <td style="border: 1px solid #cccccc;">{{ $loop->index+1 }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->nik }}</td>
                <td style="border: 1px solid #cccccc; text-align: left;">{{ $row->nama }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->jabatan }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->pekerjaan }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->spk }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->nospk }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->uraian_produk2 }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->hasil2 }}</td>
                <td style="border: 1px solid #cccccc;">{{ Str::contains($row->persen2,"%") ? $row->persen2 : $row->persen2." %" }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->uraian_produk }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->hasil }}</td>
                <td style="border: 1px solid #cccccc;">{{ Str::contains($row->persen,"%") ? $row->persen : $row->persen." %" }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->mulai }}</td>
                <td style="border: 1px solid #cccccc;">{{ $row->akhir }}</td>
                <td style="border: 1px solid #cccccc;">{{ intdiv(($row->total),60) .'.'. ($row->total)%60 }}</td>
            </tr>
            @endforeach
            <tr>
                <td style="border: 1px solid #cccccc;" colspan="15">TOTAL WAKTU LEMBUR</td>
                <td style="border: 1px solid #cccccc;">{{ intdiv(($detail->sum('total')),60) .'.'. ($detail->sum('total'))%60 }}</td>
            </tr>
        </tbody>
    </table>

    <table style="margin-top:10px" class="table">
        <tbody>
            <tr>
                <th >Diajukan oleh,</th>
                <th >Disetujui oleh,</th>
                <th >Diketahui oleh,</th>
                <th></th>
            </tr>
            <tr>
                <td style="border: 1px solid #cccccc; height: 60px;vertical-align: bottom;">{{ $overtime->pemohon }}</td>
                <td style="border: 1px solid #cccccc; vertical-align: bottom;">{{ $overtime->nmmanajer }}</td>
                <td style="border: 1px solid #cccccc; vertical-align: bottom;">
                <table>
                    <tr>
                        @if($overtime->corp == '1')
                            <!-- @if($overtime->dept == '9' || $overtime->dept == '10' || $overtime->dept == '12' || $overtime->dept == '13' || $overtime->dept == '15' || $overtime->dept == '16' || $overtime->dept == '18' || $overtime->dept == '25')
                            <td>Achmad Zainal Arifin</td>
                            @endif -->
                        @elseif($overtime->corp == '2')
                            @if($overtime->dept == '24' || $overtime->dept == '27' || $overtime->dept == '33')
                            <td>Justinus Iwan Soerjono</td>
                            @elseif($overtime->dept == '9' || $overtime->dept == '20' || $overtime->dept == '21' || $overtime->dept == '22' || $overtime->dept == '23' || $overtime->dept == '25' || $overtime->dept == '36')
                                @if(date('N', strtotime($overtime->tanggalspl)) === 6 || date('N', strtotime($overtime->tanggalspl)) === 7)
                                <td>{{ $overtime->nmppic }}</td>
                                @else
                                <td>Achmad Zainal Arifin</td>
                                @endif
                            <td>Justinus Iwan Soerjono</td>
                            @endif
                        @elseif($overtime->corp == '3')
                            @if($overtime->dept != '14')
                                @if(date('N', strtotime($overtime->tanggalspl)) === 6 || date('N', strtotime($overtime->tanggalspl)) === 7)
                                <td>{{ $overtime->nmppic }}</td>
                                @else
                            <td>Achmad Zainal Arifin</td>
                                @endif
                            <td>Justinus Iwan Soerjono</td>
                            @endif
                        @endif
                        <td>{{ $overtime->nmhr }}</td>
                    </tr>
                </table>
                </td>
                <td style="border: 1px solid #cccccc;vertical-align: bottom;">
                    <table style="border:0px solid #333;border-collapse:collapse;">
                        <tr>
                            <td colspan="2"></td>
                        </tr>
                        @php $total = 0; @endphp
                        @foreach ($makan as $key => $data)
                        @php 
                        $total+= $data; 
                        @endphp
                        <tr>
                            <td style="border-bottom: 1px solid #cccccc;">{{$key}}</td>
                            <td style="border-bottom: 1px solid #cccccc;">{{$data}}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td style="background-color: #cccccc;">Total</td>
                            <td style="background-color: #cccccc;">{{$total}}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    
</body>
</html>