<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Ujian Sidang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; background: #fff; }
        .page { width: 190mm; margin: 0 auto; padding: 10mm 0; }

        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .header-table td { vertical-align: middle; padding: 0; }
        .header-logo { width: 75px; text-align: center; }
        .header-logo img { width: 70px; height: 70px; }
        .header-info { text-align: center; padding: 0 8px; }
        .header-info .h1 { font-size: 14pt; font-weight: bold; letter-spacing: 0.5px; }
        .header-info .h2 { font-size: 12pt; font-weight: bold; }
        .header-info .h3 { font-size: 10pt; font-weight: bold; margin-top: 2px; }
        .header-info .h4 { font-size: 8pt; margin-top: 1px; }
        .header-info .alamat { font-size: 8.5pt; margin-top: 4px; }
        .garis-tebal { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 4px; margin-bottom: 10px; }

        .judul { text-align: center; margin: 12px 0 10px; }
        .judul h2 { font-size: 13pt; font-weight: bold; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px; }

        .pembuka { margin-bottom: 8px; line-height: 1.7; font-size: 11.5pt; }

        .tbl-data { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 11.5pt; }
        .tbl-data td { padding: 2px 4px; vertical-align: top; }
        .tbl-data .lbl { width: 38%; }
        .tbl-data .sep { width: 3%; }
        .tbl-data .val { width: 59%; }

        .tbl-data-2col { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 11.5pt; }
        .tbl-data-2col td { padding: 2px 4px; vertical-align: top; }
        .tbl-data-2col .lbl { width: 19%; }
        .tbl-data-2col .sep { width: 2%; }
        .tbl-data-2col .val { width: 29%; }
        .tbl-data-2col .gap { width: 2%; }

        .sub-judul { font-size: 11.5pt; margin-bottom: 6px; }

        .tbl-nilai { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 11.5pt; }
        .tbl-nilai th, .tbl-nilai td { border: 1px solid #000; padding: 5px 8px; }
        .tbl-nilai th { background: #e8e8e8; text-align: center; font-weight: bold; }
        .tbl-nilai .c { text-align: center; }

        .tbl-hasil { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 11.5pt; }
        .tbl-hasil td { padding: 2px 4px; vertical-align: top; }
        .tbl-hasil .lbl { width: 38%; }
        .tbl-hasil .sep { width: 3%; }

        .kesimpulan { text-align: center; font-weight: bold; font-size: 12pt; margin: 12px 0; }

        .tbl-ttd { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 11.5pt; }
        .tbl-ttd td { vertical-align: top; padding: 0 4px; text-align: center; }
        .tbl-ttd .ttd-space { height: 55px; }
        .tbl-ttd .nama-ttd { font-weight: bold; border-top: 1px solid #000; display: inline-block; min-width: 150px; padding-top: 3px; }
        .tbl-ttd .nip-ttd { font-size: 10.5pt; }

        @media print {
            body { margin: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .page { padding: 0; }
        }
    </style>
</head>
<body>

@php
    $nilaiMap = $nilaiList->keyBy('penguji_id');
    $nilaiPerPenguji = [];
    foreach ($assignments as $a) {
        $n = $nilaiMap->get($a->penguji_id);
        $nilaiPerPenguji[$a->posisi] = [
            'penguji' => $a->penguji,
            'nilai'   => $n ? $n->nilai_rata_rata : null,
        ];
    }
    $semuaNilai = collect($nilaiPerPenguji)->pluck('nilai')->filter(fn($v) => !is_null($v));
    $nilaiAkhir = $semuaNilai->count() > 0 ? round($semuaNilai->avg(), 2) : null;

    function hurufBA($n) {
        if (is_null($n)) return '-';
        if ($n >= 80) return 'A'; if ($n >= 68) return 'B';
        if ($n >= 56) return 'C'; if ($n >= 45) return 'D'; return 'E';
    }
    function ketBA($h) {
        return match($h) { 'A'=>'BAIK SEKALI','B'=>'BAIK','C'=>'CUKUP','D'=>'KURANG',default=>'TIDAK LULUS' };
    }
    function terbilangBA($n) {
        $s=['','Satu','Dua','Tiga','Empat','Lima','Enam','Tujuh','Delapan','Sembilan','Sepuluh',
            'Sebelas','Dua Belas','Tiga Belas','Empat Belas','Lima Belas','Enam Belas','Tujuh Belas','Delapan Belas','Sembilan Belas'];
        $p=['','','Dua Puluh','Tiga Puluh','Empat Puluh','Lima Puluh','Enam Puluh','Tujuh Puluh','Delapan Puluh','Sembilan Puluh'];
        $b=(int)$n; $d=round(($n-$b)*100);
        if($b>=20) $r=trim($p[(int)($b/10)].($b%10?' '.$s[$b%10]:''));
        else $r=$s[$b];
        if($d>0){$ds='';foreach(str_split((string)$d) as $c)$ds.=$s[(int)$c].' ';$r.=' Koma '.trim($ds);}
        return trim($r);
    }

    $jenisLabel = match($jenis) { 'kp'=>'Kerja Praktik','proposal'=>'Proposal Skripsi',default=>'Skripsi' };
    $tgl0 = $jadwal ? $jadwal->tanggal : now();
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][\Carbon\Carbon::parse($tgl0)->dayOfWeek];
    $tgl  = \Carbon\Carbon::parse($tgl0)->day;
    $bln  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][\Carbon\Carbon::parse($tgl0)->month];
    $thn  = \Carbon\Carbon::parse($tgl0)->year;
    $prodiLabel = $mahasiswa->prodi == 'IF' ? 'Teknik Informatika' : 'Sistem Informasi';
    $jenjangFull = match($mahasiswa->jenjang ?? 'S1') {
        'S1'=>'Sarjana (S-1)','S2'=>'Magister (S-2)','D3'=>'Diploma Tiga (D-3)','D4'=>'Diploma Empat (D-4)',default=>$mahasiswa->jenjang
    };
    $ketua = $nilaiPerPenguji['ketua_penguji'] ?? null;
    $p1    = $nilaiPerPenguji['penguji_1'] ?? null;
    $p2    = $nilaiPerPenguji['penguji_2'] ?? null;
@endphp

<div class="page">

    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <img src="{{ asset('assets/logounfari.png') }}" alt="Logo">
            </td>
            <td class="header-info">
                <div class="h1">UNIVERSITAS AL-GHIFARI</div>
                <div class="h2">FAKULTAS TEKNOLOGI INFORMASI</div>
                <div class="h3">TEKNIK INFORMATIKA (S.1)</div>
                <div class="h4">Terakreditasi SK BAN PT Nomor: 8334/SK/BAN-PT/AX-PPJ/S/XI/2020</div>
                <div class="h3">SISTEM INFORMASI (S.1)</div>
                <div class="h4">Terakreditasi SK BAN PT Nomor: 6987/SK/BAN-PT/Akred/S/XI/2020</div>
                <div class="alamat">Jl. Cisaranten Kulon No. 140 Telp. (022) 7835813, 7806223 Soekarno-Hatta Bandung 40293 &bull; www.unfari.ac.id</div>
            </td>
        </tr>
    </table>
    <div class="garis-tebal"></div>

    <!-- JUDUL -->
    <div class="judul">
        <h2>Berita Acara Ujian Sidang {{ $jenisLabel }}</h2>
    </div>

    <!-- PEMBUKA -->
    <div class="pembuka">
        Pada hari, <strong>{{ $hari }}</strong> &nbsp;&nbsp;
        Tanggal, <strong>{{ str_pad($tgl,2,'0',STR_PAD_LEFT) }}</strong> &nbsp;&nbsp;
        Bulan, <strong>{{ $bln }}</strong> &nbsp;&nbsp;
        Tahun, <strong>{{ $thn }}</strong> &nbsp;&nbsp;
        telah dilaksanakan Sidang {{ $jenisLabel }} terhadap mahasiswa :
    </div>

    <!-- DATA MAHASISWA -->
    <table class="tbl-data">
        <tr>
            <td class="lbl">Nama</td>
            <td class="sep">:</td>
            <td class="val"><strong>{{ $mahasiswa->name }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">NIM</td>
            <td class="sep">:</td>
            <td class="val">{{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <td class="lbl">Tempat, Tanggal Lahir</td>
            <td class="sep">:</td>
            <td class="val">{{ $mahasiswa->tempat_lahir ?? '-' }}, {{ $mahasiswa->tanggal_lahir ? \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->format('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Program Studi / Jenjang</td>
            <td class="sep">:</td>
            <td class="val">{{ $prodiLabel }} / {{ $jenjangFull }}</td>
        </tr>
        <tr>
            <td class="lbl">Semester / Angkatan</td>
            <td class="sep">:</td>
            <td class="val">{{ $mahasiswa->semester ?? '-' }}</td>
        </tr>
    </table>

    <p class="sub-judul">Dengan penilaian sebagai berikut :</p>

    <!-- TABEL NILAI -->
    <table class="tbl-nilai">
        <thead>
            <tr>
                <th style="width:6%">No</th>
                <th style="width:44%">Penguji</th>
                <th style="width:50%">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                ['no'=>'1.','label'=>'Penguji I',          'data'=>$p1],
                ['no'=>'2.','label'=>'Penguji II',         'data'=>$p2],
                ['no'=>'3.','label'=>'Penguji III (Ketua)','data'=>$ketua],
            ] as $row)
            <tr>
                <td class="c">{{ $row['no'] }}</td>
                <td>{{ $row['label'] }}{{ $row['data'] ? ' &mdash; ' . $row['data']['penguji']->name : '' }}</td>
                <td class="c">
                    @if($row['data'] && !is_null($row['data']['nilai']))
                        {{ number_format($row['data']['nilai'],2) }}
                        &nbsp;({{ terbilangBA($row['data']['nilai']) }})
                    @else
                        <em>Belum dinilai</em>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- NILAI AKHIR -->
    <table class="tbl-hasil">
        <tr>
            <td class="lbl">Nilai Akhir</td>
            <td class="sep">:</td>
            <td>
                @if(!is_null($nilaiAkhir))
                    <strong>{{ number_format($nilaiAkhir,2) }} &nbsp;({{ terbilangBA($nilaiAkhir) }})</strong>
                @else &mdash; @endif
            </td>
        </tr>
        <tr>
            <td class="lbl">Huruf Mutu</td>
            <td class="sep">:</td>
            <td>
                @if(!is_null($nilaiAkhir))
                    @php $hm = hurufBA($nilaiAkhir); @endphp
                    <strong>{{ $hm }} &nbsp;({{ ketBA($hm) }})</strong>
                @else &mdash; @endif
            </td>
        </tr>
    </table>

    <!-- KESIMPULAN -->
    <div class="kesimpulan">
        Dengan demikian yang bersangkutan dinyatakan
        <u>{{ !is_null($nilaiAkhir) && $nilaiAkhir >= 45 ? 'LULUS' : 'TIDAK LULUS' }}</u>
        Sidang {{ $jenisLabel }}
    </div>

    <!-- TTD -->
    <table class="tbl-ttd">
        <tr>
            <td colspan="2" style="text-align:center; padding-bottom:16px;">
                <p>Peserta Ujian Sidang {{ $jenisLabel }},</p>
                <div class="ttd-space"></div>
                <span class="nama-ttd">{{ $mahasiswa->name }}</span>
            </td>
        </tr>
        <tr>
            <td style="width:50%; text-align:center; vertical-align:top;">
                <p>Bandung, {{ str_pad($tgl,2,'0',STR_PAD_LEFT) }} {{ $bln }} {{ $thn }}</p>
                <p>Ketua Sidang,</p>
                <div class="ttd-space"></div>
                @if($ketua)
                    <span class="nama-ttd">{{ $ketua['penguji']->name }}</span><br>
                    <span class="nip-ttd">NIP. {{ $ketua['penguji']->nip }}</span>
                @else
                    <span class="nama-ttd">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                @endif
            </td>
            <td style="width:50%; text-align:center; vertical-align:top;">
                <p>&nbsp;</p>
                <p>Sekretaris Sidang,</p>
                <div class="ttd-space"></div>
                @if($p1)
                    <span class="nama-ttd">{{ $p1['penguji']->name }}</span><br>
                    <span class="nip-ttd">NIP. {{ $p1['penguji']->nip }}</span>
                @else
                    <span class="nama-ttd">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                @endif
            </td>
        </tr>
    </table>

</div>

<!-- Tombol Print -->
<div class="no-print" style="text-align:center; padding:16px; background:#f8f9fa; border-top:1px solid #ddd; margin-top:20px;">
    <button onclick="window.print()" style="padding:10px 28px; background:#A0522D; color:white; border:none; border-radius:8px; font-size:14px; cursor:pointer; margin-right:8px;">
        🖨️ Cetak / Simpan PDF
    </button>
    <button onclick="window.close()" style="padding:10px 20px; background:#6c757d; color:white; border:none; border-radius:8px; font-size:14px; cursor:pointer;">
        ✕ Tutup
    </button>
</div>

</body>
</html>
