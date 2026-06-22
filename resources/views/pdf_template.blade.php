<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas - {{ $nomor_surat }}</title>
    <style>
        
        @page { margin: 1.8cm 2cm 2cm 2.5cm; }
        body { font-family: Arial, sans-serif; font-size: 11pt; line-height: 1.3; color: #000; }
        
        .text-center { text-align: center; }
        .text-justify { text-align: justify; }
        .bold { font-weight: bold; }
        
        .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px double #000; margin-bottom: 12px; }
        .kop-text { text-align: center; vertical-align: middle; padding-bottom: 5px; }
        .kop-1 { font-size: 11.5pt; font-weight: bold; margin: 0; }
        .kop-2 { font-size: 9.5pt; font-weight: bold; margin: 0; letter-spacing: 0.5px; }
        .kop-3 { font-size: 11.5pt; font-weight: bold; margin: 0; }
        .kop-sub { font-size: 8pt; margin: 2px 0 0 0; font-style: italic; color: #333; }

        .title-surat { font-size: 12pt; font-weight: bold; text-decoration: underline; margin-top: 10px; margin-bottom: 2px; letter-spacing: 1px; }
        .nomor-surat { font-size: 11pt; margin-top: 0; margin-bottom: 15px; }
        
        .content-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .content-table td { padding: 3px 0; vertical-align: top; }
        .label-col { width: 15%; font-weight: bold; }
        .titik-dua { width: 3%; text-align: center; }
        
        .ttd-container { width: 100%; margin-top: 15px; float: right; }
        .ttd-box { width: 55%; float: right; font-size: 11pt; line-height: 1.3; }
        
        .tte-catatan { 
            position: fixed; 
            bottom: -1.4cm; 
            left: 0; 
            right: 0; 
            font-size: 7.5pt; 
            color: #000; 
            border-bottom: 1px solid #000; 
            padding-bottom: 4px; 
            line-height: 1.2; 
            width: 100%; 
        }

        .page-break { page-break-before: always; }
        .lampiran-info { float: right; width: 45%; font-size: 9.5pt; margin-bottom: 15px; line-height: 1.3; }
        
       
        .pegawai-table { width: 100%; border-collapse: collapse; margin-top: 5px; font-size: 9.5pt; }
        .pegawai-table th, .pegawai-table td { border: 1px solid #000; padding: 5px; vertical-align: top; }
        .pegawai-table th { background-color: transparent; text-align: center; font-weight: bold; } 
        .text-center-td { text-align: center; }
    </style>
</head>
<body>

    <div class="tte-catatan">
        Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).
    </div>

    <table class="kop-table">
        <tr>
            <td style="width: 12%; text-align: left; vertical-align: middle; padding-bottom: 5px;">
                <img src="{{ public_path('img/logo-komdigi.png') }}" style="width: 120px; height: auto;">
            </td>
            <td class="kop-text" style="width: 88%; padding-right: 70px;">
                <div class="kop-1">KEMENTERIAN KOMUNIKASI DAN DIGITAL RI</div>
                <div class="kop-2">BADAN PENGEMBANGAN SUMBER DAYA MANUSIA KOMUNIKASI DAN DIGITAL</div>
                <div class="kop-3">{{ strtoupper($nama_kantor) }}</div>
                <div class="kop-sub">Jl. Prof. Abdurrahman Basalamah II No 25 Makassar 90231, www.komdigi.go.id</div>
            </td>
        </tr>
    </table>

    <div class="text-center">
        <div class="title-surat">SURAT TUGAS</div>
        <div class="nomor-surat">Nomor: {{ $nomor_surat }}</div>
    </div>

    <table class="content-table">
        <tr>
            <td class="label-col">Menimbang</td>
            <td class="titik-dua">:</td>
            <td class="text-justify">{!! nl2br(e($menimbang)) !!}</td>
        </tr>
        <tr>
            <td class="label-col" style="padding-top: 5px;">Dasar</td>
            <td class="titik-dua" style="padding-top: 5px;">:</td>
            <td class="text-justify" style="padding-top: 5px;">{{ $dasar }}</td>
        </tr>
    </table>

    <div class="text-center bold" style="margin: 12px 0 8px 0; font-size: 11pt; letter-spacing: 2px;">
        MEMBERI TUGAS
    </div>

    <table class="content-table">
        <tr>
            <td class="label-col">Kepada</td>
            <td class="titik-dua">:</td>
            <td>{{ $kepada }}</td>
        </tr>
        <tr>
            <td class="label-col" style="padding-top: 5px;">Untuk</td>
            <td class="titik-dua" style="padding-top: 5px;">:</td>
            <td class="text-justify" style="padding-top: 5px;">
                1. {{ $untuk }} <br>
                2. Pelaksanaan Tugas dilaksanakan selama 1 (satu) hari pada tanggal {{ date('d F Y', strtotime($tanggal)) }}
            </td>
        </tr>
    </table>

    <p class="text-justify" style="margin-top: 10px; margin-bottom: 5px;">
        Biaya yang diperlukan untuk pelaksanaan tugas ini dibebankan pada {{ $biaya }}.
    </p>
    <p class="text-justify" style="margin-top: 0;">
        Demikian surat tugas ini dibuat untuk dilaksanakan dengan seksama dan penuh tanggung jawab.
    </p>

    <div class="ttd-container">
        <div class="ttd-box">
            Makassar, {{ date('d F Y', strtotime($tanggal . ' -3 days')) }} <br>
            Plt. Kepala Balai Besar Pelatihan Sumber Daya<br>Manusia Komunikasi dan Digital Makassar
            <br><br><br><br>
            <span class="bold" style="text-decoration: underline;">{{ $nama_kabalai }}</span>
        </div>
    </div>


    <div class="page-break"></div>
    
    <div class="lampiran-info">
        Lampiran Surat Tugas<br>
        Nomor : {{ $nomor_surat }}<br>
        Tanggal : {{ date('d F Y', strtotime($tanggal . ' -3 days')) }}
    </div>
    
    <div style="clear: both;"></div>
    <center><p class="bold" style="text-decoration: underline; margin-top: 0; margin-bottom: 5px;">Daftar Terlampir</p></center>

    <table class="pegawai-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="40%">Nama, NIP</th>
                <th width="25%">Pangkat, Gol/ Ruang</th>
                <th width="20%">Jabatan</th>
                <th width="10%">Jumlah JP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daftar_pegawai as $index => $peg)
            <tr>
                <td class="text-center-td">{{ $index + 1 }}</td>
                <td>
                    <span class="bold">{{ $peg['nama'] }}</span> <br> 
                    NIP. {{ $peg['nip'] }}
                </td>
                <td>{{ $peg['pangkat'] }},<br>{{ $peg['golongan'] }}</td>
                <td>{{ $peg['jabatan'] }}</td>
                <td class="text-center-td bold">{{ $peg['jp'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>