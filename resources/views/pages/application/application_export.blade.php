<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplikasi Pelamar - {{ $user->name }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            color:#333;
            text-align:left;
            font-size: 8pt;
            margin:0;
        }
        .container{
            margin:0 auto;
            margin-top:10px;
            padding:0px;
            width:750px;
            height:auto;
            background-color:#fff;
        }
        caption{
            font-size: 8pt;
            margin-bottom:15px;
        }
        table{
            border:0px solid #333;
            border-collapse:collapse;
            margin:0 auto;
            width:100%;
        }
        th{
            padding:3px;
            border:1px solid #aaaaaa;
            font-size: 8pt;
            background-color: #cccccc;
        }

        tr{
            padding:3px;
            font-size: 8pt;
        }

        td {
            padding:3px;
            font-size: 8pt;
        }

        h4, p{
            margin:0px;

        }
        table{
            border: 0px;
            margin-top: 10px;
            margin-left: 0cm;
            margin-right: 2cm;
            page-break-inside: avoid;
            width: 100%;
        }

        tbody{
            text-align: center;
        }

        .page-break {
            page-break-after: always;
        }
        @page { margin: 150px 50px; }
        header { position: fixed; top: -100px; left: 0px; right: 0px; height: auto; }
        footer { position: fixed; bottom: -100px; left: 0px; right: 0px; height: 50px; }
        p { page-break-after: always; }
        p:last-child { page-break-after: never; }
    </style>
</head>

<body>
    <header>
        <table>
            <tr>
                <td style="text-align: left; width: 300px;"><img src="logo.png" height="50px"></td>
                <td style="text-align: right;"><h2>APLIKASI PELAMAR</h2></td>
            </tr>
        </table>
    </header>
    <table style="margin-top: -40px;">
        <tr>
            <td style="width: 80.3%;"></td>
            <td style="border: 1px solid #000; width: 102px; font-weight: bolder; font-size: 10pt;"><b>RAHASIA</b></td>
            <td></td>
        </tr>
    </table>
    <table>
            <tr>
                <td style="width: auto; text-align: right">Posisi yang dilamar</td>
                <td style="width:5px;">:</td>
                <td style="width: 120px; text-align: left;">{{ '' }}</td>
            </tr>
            <tr>
                <td style="width: auto; text-align: right">Posisi lain yang diminati</td>
                <td style="width:5px">:</td>
                <td style="width: 120px; text-align: left;">{{ '' }}</td>
            </tr>
            <tr>
                <td style="width: auto; text-align: right">Sumber informasi lowongan</td>
                <td style="width:5px">:</td>
                <td style="width: 120px; text-align: left;">{{ '' }}</td>
            </tr>
            <tr>
                <td style="width: auto; text-align: right">Memiliki kerabat/saudara di PT. Dwida Jaya Tama</td>
                <td style="width:5px">:</td>
                <td style="width: 120px; text-align: left;">{{''}}
                </td>
            </tr>

            <tr>
                <td style="width: auto; text-align: right">Jika "Ya", tuliskan nama dan posisinya</td>
                <td style="width:5px">:</td>
                <td style="width: 120px; text-align: left;">{{ '' }}</td>
            </tr>

            <tr>
                <td style="width: auto; text-align: right">Jadwal interview</td>
                <td style="width:10px">:</td>
                <td style="width: 120px; text-align: left;"><strong>{{ '' }}</strong></td>
            </tr>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="9" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>IDENTITAS DIRI</h4></td>
            </tr>

            <tr>
                <td style="text-align: left;">Nama Lengkap</td>
                <td>:</td>
                <td style="text-align: left;" colspan="4">{{ '' }}</td>
                <td style="text-align: left;">Panggilan</td>
                <td>:</td>
                <td style="text-align: left;">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left;">e-Mail</td>
                <td>:</td>
                <td style="text-align: left;" colspan="7">{{ '' }}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Jenis Kelamin</td>
                <td>:</td>
                <td style="text-align: left;" colspan="4">{{ ''}}</td>
                <td style="text-align: left">Kewarganegaraan</td>
                <td>:</td>
                <td style="text-align: left;">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left; width:100px">Tempat, Tanggal Lahir</td>
                <td>:</td>
                <td style="text-align: left; width:120px;">{{ ''}}</td>

                <td style="text-align: left; width:50px">Agama</td>
                <td>:</td>
                <td style="text-align: left; width:80px;">{{ ''}}</td>

                <td style="text-align: left; width:100px">Golongan Darah</td>
                <td>:</td>
                <td style="text-align: left; width:auto;">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Nomor KTP</td>
                <td>:</td>
                <td style="text-align: left" colspan="7">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Alamat sesuai KTP</td>
                <td>:</td>
                <td style="text-align: left" colspan="7">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Alamat Domisili</td>
                <td>:</td>
                <td style="text-align: left" colspan="7">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Nomor Kontak</td>
                <td>:</td>
                <td style="text-align: left" colspan="7">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Status Perkawinan</td>
                <td>:</td>
                <td style="text-align: left" colspan="7">{{ ''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Hobi</td>
                <td>:</td>
                <td style="text-align: left" colspan="7">{{ ''}}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="6" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>SUSUNAN ANGGOTA KELUARGA (TERMASUK DIRI ANDA)</h4></td>
            </tr>
            <tr>
                <th style="width: 75px;border:1pt solid #000000">Hubungan Keluarga</th>
                <th style="border:1pt solid #000000">Nama</th>
                <th style="width: 30px;border:1pt solid #000000">L/P</th>
                <th style="width: 150px;border:1pt solid #000000">Tempat/Tanggal Lahir</th>
                <th style="width: 75px;border:1pt solid #000000">Pendidikan</th>
                <th style="width: 75px;border:1pt solid #000000">Pekerjaan</th>
            </tr>
            @if ($ayah)
            <tr>
                <td style="border:1pt solid #000000">Ayah</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{ ''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            @endif
            $@if ($ibu)
            <tr>
                <td style="border:1pt solid #000000">Ibu</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            @endif
            {{ $i = 1; }}
            @foreach ($kakak as $row)
            <tr>
                <td style="border:1pt solid #000000">Anak {{ $i++ }}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            @endforeach
            <tr>
                <td style="border:1pt solid #000000">Anak {{ $i++ }}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000"></td>
                {{-- <td style="border:1pt solid #000000">{{''}}</td> --}}
            </tr>
            @foreach ($adik as $row)
            <tr>
                <td style="border:1pt solid #000000">Anak {{ $i++ }}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            @endforeach
        </tbody>
        <tr>
            <td colspan="6" style="color: white">.</td>
        </tr>
    </table>

    @if ($profil->status ?? 'Lajang' != 'Lajang')
    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="6" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>DIISI BILA SUDAH MENIKAH</h4></td>
            </tr>
            <tr>
                <th style="width: 75px;border:1pt solid #000000">Hubungan Keluarga</th>
                <th style="border:1pt solid #000000">Nama</th>
                <th style="width: 30px;border:1pt solid #000000">L/P</th>
                <th style="width: 150px;border:1pt solid #000000">Tempat/Tanggal Lahir</th>
                <th style="width: 75px;border:1pt solid #000000">Pendidikan</th>
                <th style="width: 75px;border:1pt solid #000000">Pekerjaan</th>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">{{$pasangan->status}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            {{ $x = 1; }}
            @foreach ($anak as $row)
            <tr>
                <td style="border:1pt solid #000000">Anak {{ $x++ }}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            @endforeach
        </tbody>
        <tr>
            <td colspan="6" style="color: white">.</td>
        </tr>
    </table>
    @endif

    {{--  --}}

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="6" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>LATAR BELAKANG PENDIDIKAN FORMAL</h4></td>
            </tr>
            <tr>
                <th style="width: 75px;border:1pt solid #000000">Jenjang</th>
                <th style="border:1pt solid #000000">Nama Sekolah</th>
                <th style="width: 125px;border:1pt solid #000000">Kota</th>
                <th style="width: 75px;border:1pt solid #000000">Jurusan/Fakultas</th>
                <th style="width: 75px;border:1pt solid #000000">Masuk</th>
                <th style="width: 75px;border:1pt solid #000000">Keluar</th>
            </tr>
            @forelse ($study as $row)
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Data belum lengkap.</td>
            </tr>
            @endforelse
        </tbody>
        <tr>
            <td colspan="6" style="color: white">.</td>
        </tr>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="5" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>PENDIDIKAN NON-FORMAL (KURSUS / SEMINAR / PENATARAN)</h4></td>
            </tr>
            <tr>
                <th style="border:1pt solid #000000">Pendidikan</th>
                <th style="width: 75px;border:1pt solid #000000">Tahun</th>
                <th style="width: 75px;border:1pt solid #000000">Durasi</th>
                <th style="width: 75px;border:1pt solid #000000">Ijazah</th>
                <th style="width: 75px;border:1pt solid #000000">Sumber Biaya</th>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="5" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>KEMAMPUAN BAHASA</h4></td>
            </tr>
            <tr>
                <th style="border:1pt solid #000000">Bahasa</th>
                <th style="width: 75px;border:1pt solid #000000">Bicara</th>
                <th style="width: 75px;border:1pt solid #000000">Membaca</th>
                <th style="width: 75px;border:1pt solid #000000">Menulis</th>
                <th style="width: auto;border:1pt solid #000000">Keterangan</th>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="4" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>KEGIATAN SOSIAL/POLITIK/PROFESIONAL YANG PERNAH DIIKUTI</h4></td>
            </tr>
            <tr>
                <th style="border:1pt solid #000000">Kegiatan</th>
                <th style="width: 100px;border:1pt solid #000000">Tahun</th>
                <th style="width: auto;border:1pt solid #000000">Jabatan</th>
                <th style="width: auto;border:1pt solid #000000">Keterangan</th>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="4" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>REFERENSI</h4></td>
            </tr>
            <tr>
                <th style="border:1pt solid #000000">Nama</th>
                <th style="width: 150px;border:1pt solid #000000">Perusahaan</th>
                <th style="width: 100px;border:1pt solid #000000">Kontak</th>
                <th style="width: 150px;border:1pt solid #000000">Jabatan / Posisi</th>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
            <tr>
                <td style="border:1pt solid #000000">&nbsp;</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
                <td style="border:1pt solid #000000">{{''}}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td colspan="9" style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>RIWAYAT PEKERJAAN</h4></td>
            </tr>

            @forelse ($career as $row)
            @if($loop->iteration < 5)
           <tr>
               <td style="text-align: left; width:200px">Nama Perusahaan</td>
               <td style="width: 20px">:</td>
               <td colspan="7" style="text-align: left">{{''}}</td>
           </tr>
           <tr>
                <td style="text-align: left">Alamat Perusahaan</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">{{''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Jabatan / Posisi</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">{{''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Periode</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">{{''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Total Gaji dan Tunjangan</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">Rp. {{''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Detail Pekerjaan</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">{{''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Prestasi</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">{{''}}</td>
            </tr>
            <tr>
                <td style="text-align: left">Alasan Pengunduran Diri</td>
                <td>:</td>
                <td colspan="7" style="text-align: left">{{''}}</td>
            </tr>
            <tr>
                <td colspan="9" style="text-align: center;border:1pt solid #000000"></td>
            </tr>
            @endif
            @empty
            <tr>
                <td class="text-center">Belum mempunyai riwayat pekerjaan.</td>
            </tr>
            @endforelse
        </tbody>
        <tr>
            <td colspan="9" style="color: white">.</td>
        </tr>
    </table>

    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>INFORMASI DIRI LAINNYA</h4></td>
            </tr>

            @foreach ($quest as $row)
            <tr>
                <td style="text-align: left; width:200px"><strong>1. Apa alasan Anda bersedia mengikuti proses rekrutmen di PT. Dwida Jaya Tama?</strong></td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
             <tr>
                <td style="text-align: left; width:200px"><strong>2. Sebutkan bidang yang menjadi minat Anda dalam bekerja, jelaskan!</strong></td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
             <tr>
                <td style="text-align: left; width:200px"><strong>3. Apa rencana Anda dalam 3 - 5 tahun ke depan?</strong></td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
             <tr>
                <td style="text-align: left; width:200px"><strong>4. Prestasi apa saja yang pernah Anda raih?</strong></td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
             <tr>
                <td style="text-align: left; width:200px"><strong>5. Apakah saat ini, Anda melamar pekerjaan di perusahaan selain PT. Dwida Jaya Tama? Jika ya, sebutkan!</strong></td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
             @endforeach
        </tbody>
    </table>
    <div class="page-break"></div>
    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>GAMBARAN DIRI</h4></td>
            </tr>

            @foreach ($quest as $row)
            <tr>
                <td style="text-align: left; width:200px"><strong>Berikan gambaran mengenai diri Anda, mencakup: kehidupan keluarga, hobi, tokoh yang menginspirasi, kondisi yang tidak sesuai dengan harapan di tempat kerja saat ini dan diharapkan di PT. Dwida Jaya Tama, dan kontribusi yang dapat diberikan kepada PT. Dwida Jaya Tama apabila bergabung.</strong></td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
             @endforeach
        </tbody>
    </table>
    <div class="page-break"></div>
    <table>
        <tbody style="border:1pt solid #000000">
            <tr>
                <td style="text-align: center; border:1pt solid #000000;background:lightgray"><h4>HASIL INTERVIEW</h4></td>
            </tr>
            <tr>
                <td style="text-align: left; width:200px">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left; width:200px">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align: left">&nbsp;</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
