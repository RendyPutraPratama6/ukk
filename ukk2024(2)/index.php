<?php
session_start();

if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['nama' => 'Aldi',  'mtk' => 75, 'bahasa' => 89, 'ipa' => 90],
        ['nama' => 'Citra', 'mtk' => 90, 'bahasa' => 78, 'ipa' => 80],
        ['nama' => 'Ani',   'mtk' => 70, 'bahasa' => 68, 'ipa' => 65],
        ['nama' => 'Radja', 'mtk' => 70, 'bahasa' => 65, 'ipa' => 65],
        ['nama' => 'Anang', 'mtk' => 70, 'bahasa' => 89, 'ipa' => 90],
    ];
}

function nilai($s) {
    return [$s['mtk'], $s['bahasa'], $s['ipa']];
}

function total($s) {
    return array_sum(nilai($s));
}

function rataRata($s) {
    return total($s) / count(nilai($s));
}

function keterangan($s) {
    return rataRata($s) >= 70 ? 'Lulus' : 'Tidak Lulus';
}

function warna($s) {
    return keterangan($s) === 'Lulus' ? 'lulus' : 'gagal';
}

function aman($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $opsi = ['options' => ['min_range' => 0, 'max_range' => 100]];
    $mtk = filter_var($_POST['mtk'] ?? '', FILTER_VALIDATE_INT, $opsi);
    $bahasa = filter_var($_POST['bahasa'] ?? '', FILTER_VALIDATE_INT, $opsi);
    $ipa = filter_var($_POST['ipa'] ?? '', FILTER_VALIDATE_INT, $opsi);
    if ($nama === '' || $mtk === false || $bahasa === false || $ipa === false) {
        $pesan = 'Isi nama dan nilai berupa angka bulat 0 sampai 100.';
    } else {
        $_SESSION['siswa'][] = compact('nama', 'mtk', 'bahasa', 'ipa');
        header('Location: index.php');
        exit;
    }
}

$siswa = $_SESSION['siswa'];
$semuaRata = array_map('rataRata', $siswa);
$i = filter_input(INPUT_GET, 'index', FILTER_VALIDATE_INT);
$detail = is_int($i) ? ($siswa[$i] ?? null) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Pengolahan Nilai Ujian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if ($detail): $s = $detail; ?>
<main>
    <h3>Detail Nilai Siswa</h3>
    <div class="gulir">
    <table>
        <tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Tertinggi</th><th>Terendah</th><th>Rata-rata</th><th>Keterangan</th></tr>
        <tr>
            <td><?= aman($s['nama']) ?></td>
            <td><?= $s['mtk'] ?></td>
            <td><?= $s['bahasa'] ?></td>
            <td><?= $s['ipa'] ?></td>
            <td><?= total($s) ?></td>
            <td><?= max(nilai($s)) ?></td>
            <td><?= min(nilai($s)) ?></td>
            <td><?= number_format(rataRata($s), 2) ?></td>
            <td class="<?= warna($s) ?>"><?= keterangan($s) ?></td>
        </tr>
    </table>
    </div>
    <p><a href="index.php">Kembali ke daftar</a></p>
</main>
<?php else: ?>
<header>
    <img src="logo.png" alt="Logo sekolah" onerror="this.remove()">
    <h1>Aplikasi Pengolahan Nilai Ujian</h1>
    <h2>SMK Negeri 1 Tengaran</h2>
    <p>Jl. Darun Na'im, Desa Karangduren, Kec. Tengaran, Kab. Semarang</p>
</header>
<main>
    <form method="post" class="kotak">
        <?php if ($pesan): ?>
            <p class="gagal"><?= aman($pesan) ?></p>
        <?php endif; ?>
        <label>Nama Siswa <input type="text" name="nama" required></label>
        <label>Nilai Matematika <input type="number" name="mtk" min="0" max="100" required></label>
        <label>Nilai Bahasa <input type="number" name="bahasa" min="0" max="100" required></label>
        <label>Nilai IPA <input type="number" name="ipa" min="0" max="100" required></label>
        <button type="submit">Tambah Data</button>
    </form>

    <h3>Daftar Nilai Siswa</h3>
    <div class="gulir">
    <table>
        <tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th></tr>
        <?php foreach ($siswa as $i => $s): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= aman($s['nama']) ?></td>
            <td><?= $s['mtk'] ?></td>
            <td><?= $s['bahasa'] ?></td>
            <td><?= $s['ipa'] ?></td>
            <td><?= total($s) ?></td>
            <td><?= number_format(rataRata($s), 2) ?></td>
            <td class="<?= warna($s) ?>"><?= keterangan($s) ?></td>
            <td><a href="index.php?index=<?= $i ?>">Detail</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>

    <div class="ringkasan">
        <p class="kotak">Rata-rata tertinggi <strong><?= number_format(max($semuaRata), 2) ?></strong></p>
        <p class="kotak">Rata-rata terendah <strong><?= number_format(min($semuaRata), 2) ?></strong></p>
    </div>
</main>
<?php endif; ?>
</body>
</html>
