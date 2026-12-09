<?php // Awal kode PHP
session_start(); // Memulai session untuk menyimpan data siswa

if (!isset($_SESSION['siswa'])) { // Jika data belum ada, isi data contoh
    $_SESSION['siswa'] = [ // Array daftar siswa
        ['nama' => 'Aldi',  'mtk' => 75, 'bahasa' => 89, 'ipa' => 90], // Data siswa 1
        ['nama' => 'Citra', 'mtk' => 90, 'bahasa' => 78, 'ipa' => 80], // Data siswa 2
        ['nama' => 'Ani',   'mtk' => 70, 'bahasa' => 68, 'ipa' => 65], // Data siswa 3
        ['nama' => 'Radja', 'mtk' => 70, 'bahasa' => 65, 'ipa' => 65], // Data siswa 4
        ['nama' => 'Anang', 'mtk' => 70, 'bahasa' => 89, 'ipa' => 90], // Data siswa 5
    ]; // Akhir array
} // Akhir pengecekan

function nilai($s) { // Fungsi mengambil tiga nilai siswa
    return [$s['mtk'], $s['bahasa'], $s['ipa']]; // Kembalikan dalam bentuk array
} // Akhir fungsi

function total($s) { // Fungsi menghitung nilai total
    return array_sum(nilai($s)); // Jumlahkan semua nilai
} // Akhir fungsi

function rataRata($s) { // Fungsi menghitung rata-rata
    return total($s) / count(nilai($s)); // Total dibagi jumlah mapel
} // Akhir fungsi

function keterangan($s) { // Fungsi menentukan kelulusan
    return rataRata($s) >= 70 ? 'Lulus' : 'Tidak Lulus'; // Lulus jika rata-rata minimal 70
} // Akhir fungsi

function warna($s) { // Fungsi menentukan class warna
    return keterangan($s) === 'Lulus' ? 'lulus' : 'gagal'; // Hijau atau merah
} // Akhir fungsi

function aman($teks) { // Fungsi mengamankan teks
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8'); // Mencegah serangan XSS
} // Akhir fungsi
$pesan = ''; // Variabel pesan kesalahan

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Jika form dikirim
    $nama = trim($_POST['nama'] ?? ''); // Ambil nama tanpa spasi berlebih
    $opsi = ['options' => ['min_range' => 0, 'max_range' => 100]]; // Batas nilai 0-100
    $mtk = filter_var($_POST['mtk'] ?? '', FILTER_VALIDATE_INT, $opsi); // Validasi Matematika
    $bahasa = filter_var($_POST['bahasa'] ?? '', FILTER_VALIDATE_INT, $opsi); // Validasi Bahasa
    $ipa = filter_var($_POST['ipa'] ?? '', FILTER_VALIDATE_INT, $opsi); // Validasi IPA
    if ($nama === '' || $mtk === false || $bahasa === false || $ipa === false) { // Jika tidak valid
        $pesan = 'Isi nama dan nilai berupa angka bulat 0 sampai 100.'; // Isi pesan kesalahan
    } else { // Jika valid
        $_SESSION['siswa'][] = compact('nama', 'mtk', 'bahasa', 'ipa'); // Simpan data siswa
        header('Location: index.php'); // Muat ulang agar data tidak terkirim dua kali
        exit; // Hentikan program
    } // Akhir validasi
} // Akhir proses form

$siswa = $_SESSION['siswa']; // Ambil semua data siswa
$semuaRata = array_map('rataRata', $siswa); // Hitung rata-rata setiap siswa
$i = filter_input(INPUT_GET, 'index', FILTER_VALIDATE_INT); // Ambil index dari URL
$detail = is_int($i) ? ($siswa[$i] ?? null) : null; // Data siswa yang dipilih, jika ada
?>
<!DOCTYPE html> <!-- Dokumen HTML5 -->
<html lang="id"> <!-- Bahasa Indonesia -->
<head> <!-- Awal head -->
    <meta charset="UTF-8"> <!-- Pengkodean karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsif di HP -->
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- Judul tab -->
    <link rel="stylesheet" href="style.css"> <!-- Memanggil CSS -->
</head> <!-- Akhir head -->
<body> <!-- Awal body -->
<?php if ($detail): $s = $detail; ?> <!-- Tampilan halaman detail -->
<main> <!-- Konten detail -->
    <h3>Detail Nilai Siswa</h3> <!-- Judul halaman -->
    <div class="gulir"> <!-- Agar tabel bisa digeser -->
    <table> <!-- Awal tabel -->
        <tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Tertinggi</th><th>Terendah</th><th>Rata-rata</th><th>Keterangan</th></tr> <!-- Kepala tabel -->
        <tr> <!-- Baris data -->
            <td><?= aman($s['nama']) ?></td> <!-- Nama -->
            <td><?= $s['mtk'] ?></td> <!-- Matematika -->
            <td><?= $s['bahasa'] ?></td> <!-- Bahasa -->
            <td><?= $s['ipa'] ?></td> <!-- IPA -->
            <td><?= total($s) ?></td> <!-- Total -->
            <td><?= max(nilai($s)) ?></td> <!-- Nilai tertinggi -->
            <td><?= min(nilai($s)) ?></td> <!-- Nilai terendah -->
            <td><?= number_format(rataRata($s), 2) ?></td> <!-- Rata-rata -->
            <td class="<?= warna($s) ?>"><?= keterangan($s) ?></td> <!-- Keterangan -->
        </tr> <!-- Akhir baris -->
    </table> <!-- Akhir tabel -->
    </div> <!-- Akhir pembungkus -->
    <p><a href="index.php">Kembali ke daftar</a></p> <!-- Tautan kembali -->
</main> <!-- Akhir konten detail -->
<?php else: ?> <!-- Tampilan halaman utama -->
<header> <!-- Kop aplikasi -->
    <img src="logo.png" alt="Logo sekolah" onerror="this.remove()"> <!-- Logo, disembunyikan jika tidak ada -->
    <h1>Aplikasi Pengolahan Nilai Ujian</h1> <!-- Nama aplikasi -->
    <h2>SMK Negeri 1 Tengaran</h2> <!-- Nama sekolah -->
    <p>Jl. Darun Na'im, Desa Karangduren, Kec. Tengaran, Kab. Semarang</p> <!-- Alamat -->
</header> <!-- Akhir kop -->
<main> <!-- Konten utama -->
    <form method="post" class="kotak"> <!-- Form input data -->
        <?php if ($pesan): ?> <!-- Jika ada kesalahan -->
            <p class="gagal"><?= aman($pesan) ?></p> <!-- Tampilkan pesan -->
        <?php endif; ?> <!-- Akhir kondisi -->
        <label>Nama Siswa <input type="text" name="nama" required></label> <!-- Input nama -->
        <label>Nilai Matematika <input type="number" name="mtk" min="0" max="100" required></label> <!-- Input Matematika -->
        <label>Nilai Bahasa <input type="number" name="bahasa" min="0" max="100" required></label> <!-- Input Bahasa -->
        <label>Nilai IPA <input type="number" name="ipa" min="0" max="100" required></label> <!-- Input IPA -->
        <button type="submit">Tambah Data</button> <!-- Tombol simpan -->
    </form> <!-- Akhir form -->

    <h3>Daftar Nilai Siswa</h3> <!-- Judul tabel -->
    <div class="gulir"> <!-- Agar tabel bisa digeser di HP -->
    <table> <!-- Awal tabel -->
        <tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th></tr> <!-- Kepala tabel -->
        <?php foreach ($siswa as $i => $s): ?> <!-- Ulangi setiap siswa -->
        <tr> <!-- Awal baris -->
            <td><?= $i + 1 ?></td> <!-- Nomor urut -->
            <td><?= aman($s['nama']) ?></td> <!-- Nama -->
            <td><?= $s['mtk'] ?></td> <!-- Nilai Matematika -->
            <td><?= $s['bahasa'] ?></td> <!-- Nilai Bahasa -->
            <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
            <td><?= total($s) ?></td> <!-- Nilai total -->
            <td><?= number_format(rataRata($s), 2) ?></td> <!-- Rata-rata 2 desimal -->
            <td class="<?= warna($s) ?>"><?= keterangan($s) ?></td> <!-- Status kelulusan -->
            <td><a href="index.php?index=<?= $i ?>">Detail</a></td> <!-- Tautan detail -->
        </tr> <!-- Akhir baris -->
        <?php endforeach; ?> <!-- Akhir perulangan -->
    </table> <!-- Akhir tabel -->
    </div> <!-- Akhir pembungkus -->

    <div class="ringkasan"> <!-- Statistik kelas -->
        <p class="kotak">Rata-rata tertinggi <strong><?= number_format(max($semuaRata), 2) ?></strong></p> <!-- Nilai tertinggi -->
        <p class="kotak">Rata-rata terendah <strong><?= number_format(min($semuaRata), 2) ?></strong></p> <!-- Nilai terendah -->
    </div> <!-- Akhir statistik -->
</main> <!-- Akhir konten -->
<?php endif; ?> <!-- Akhir pemilihan tampilan -->
</body> <!-- Akhir body -->
</html> <!-- Akhir HTML -->
