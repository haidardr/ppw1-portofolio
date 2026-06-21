<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas PHP & JavaScript</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
        table { border-collapse: collapse; width: 50%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .section { margin-bottom: 30px; padding: 15px; border: 1px solid #ccc; border-radius: 8px;}
    </style>
</head>
<body>

    <!-- Bagian 1a: Profil Diri -->
    <div class="section">
        <h3>A. Profil Diri</h3>
        <?php
        // Deklarasi Variabel Profil
        $nama = "Haidar Daffa";
        $nim = "123456789"; // Silakan ganti dengan NIM aslimu
        $prodi = "Teknik Informatika";
        $asal_kota = "Jakarta"; // Silakan ganti dengan kota aslimu
        ?>
        <table>
            <tr>
                <th>Atribut</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                <td>Nama</td>
                <td><?php echo $nama; ?></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><?php echo $nim; ?></td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td><?php echo $prodi; ?></td>
            </tr>
            <tr>
                <td>Asal Kota</td>
                <td><?php echo $asal_kota; ?></td>
            </tr>
        </table>
    </div>

    <!-- Bagian 1b: Hitung Indeks Massa Tubuh (IMT) -->
    <div class="section">
        <h3>B. Kalkulator Indeks Massa Tubuh (IMT)</h3>
        <?php
        function hitungIMT($berat, $tinggi) {
            // Rumus IMT = Berat (kg) / (Tinggi (m) * Tinggi (m))
            $imt = $berat / ($tinggi * $tinggi);
            
            if ($imt < 18.5) {
                return 'Kurus';
            } elseif ($imt >= 18.5 && $imt <= 24.9) {
                return 'Normal';
            } elseif ($imt >= 25 && $imt <= 29.9) {
                return 'Gemuk';
            } else {
                return 'Obesitas';
            }
        }

        // Contoh Penggunaan
        $berat_badan = 65; // dalam kg
        $tinggi_badan = 1.70; // dalam meter (170 cm)
        $kategori = hitungIMT($berat_badan, $tinggi_badan);
        
        echo "<p>Berat: <strong>{$berat_badan} kg</strong> | Tinggi: <strong>{$tinggi_badan} m</strong></p>";
        echo "<p>Kategori IMT: <strong>{$kategori}</strong></p>";
        ?>
    </div>

    <!-- Bagian 1c: Sisa Hari dalam Bulan Ini -->
    <div class="section">
        <h3>C. Informasi Bulan</h3>
        <?php
        // Array untuk menerjemahkan nama bulan ke Bahasa Indonesia
        $bulan_indo = [
            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
        ];

        $nama_bulan_inggris = date('F'); // Mendapatkan nama bulan saat ini
        $nama_bulan = $bulan_indo[$nama_bulan_inggris]; 
        
        $total_hari = date('t'); // Total hari dalam bulan ini
        $hari_ini = date('j'); // Tanggal hari ini
        $sisa_hari = $total_hari - $hari_ini;

        echo "<p>Saat ini adalah bulan <strong>{$nama_bulan}</strong>.</p>";
        echo "<p>Tersisa <strong>{$sisa_hari} hari</strong> lagi di bulan ini.</p>";
        ?>
    </div>

</body>
</html>