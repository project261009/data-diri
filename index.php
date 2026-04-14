<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas PHP - Syifa Aulia Rahman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Tugas Syifa Aulia Rahman</h1>
    <H1>Variabel Output</h1>

    <?php
    $nama = "Syifa Aulia Rahman";
    $panggilan = "Cipa";
    $sekolah = "SMKN 1 GUNUNG PUTRI";
    $jurusan = "PPLG";
    $hobi = "Memasak, Bernyanyi, dan Makan";
    $citaCita = "Menjadi orang yang sukses";
    ?>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nama Lengkap</td>
                <td><?php echo $nama; ?></td>
            </tr>
            <tr>
                <td>Nama Panggilan</td>
                <td><?php echo $panggilan; ?></td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td><?php echo $sekolah; ?></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><?php echo $jurusan; ?></td>
            </tr>
            <tr>
                <td>Hobi</td>
                <td><?php echo $hobi; ?></td>
            </tr>
            <tr>
                <td>Cita-cita</td>
                <td><?php echo $citaCita; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Operasi Matematika</div>
    
    <?php
    $r = 7;
    $luas = pi() * $r * $r;
    $sisi = 5;
    $volume = $sisi ** 3;
    $c = 100;
    $f = ($c * 9/5) + 32;
    ?>

    <table>
        <thead>
            <tr>
                <th>Perhitungan</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Luas Lingkaran (r=7)</td>
                <td class="highlight"><?php echo number_format($luas, 2); ?> cm²</td>
            </tr>
            <tr>
                <td>Volume Kubus (sisi=5)</td>
                <td class="highlight"><?php echo $volume; ?> cm³</td>
            </tr>
            <tr>
                <td>Konversi 100°C ke Fahrenheit</td>
                <td class="highlight"><?php echo $f; ?> °F</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Format Tanggal</div>

    <?php
    date_default_timezone_set('Asia/Jakarta');
    $tglStr = date("l, d F Y");
    $jamStr = date("H:i:s");

    $ulangTahun = "2027-04-26"; 
    $tglSekarang = time();
    $tglUltah = strtotime($ulangTahun);
    $selisihDetik = $tglUltah - $tglSekarang;
    $selisihHari = ceil($selisihDetik / (60 * 60 * 24));
    ?>

    <table>
        <thead>
            <tr>
                <th>Informasi</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tanggal Hari Ini</td>
                <td class="highlight"><?php echo $tglStr; ?></td>
            </tr>
            <tr>
                <td>Jam Sekarang</td>
                <td class="highlight"><?php echo $jamStr; ?></td>
            </tr>
            <tr>
                <td>Selisih ke Ulang Tahun</td>
                <td class="highlight"><?php echo $selisihHari; ?> hari lagi</td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>