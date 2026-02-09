<?php
// Ambil data film dari URL
$film = $_GET['film'] ?? '';
$img  = $_GET['img'] ?? '';

// Inisialisasi variabel
$admin = 2500;
$total = 0;

$jam = '';
$ruangan_text = '';
$jumlah = 0;
$harga = 0;
$biaya_admin = 0;
$tambahan_jam = 0;

// Proses ketika tombol Hitung ditekan
if (isset($_POST['hitung'])) {
    $jam = $_POST['jam'];
    $harga = $_POST['ruangan'];
    $jumlah = $_POST['jumlah'];

    // Tentukan jenis ruangan
    $ruangan_text = ($harga == 150000) ? 'VIP' : 'Reguler';

    // Hitung biaya admin
    $biaya_admin = $admin * $jumlah;

    // Total awal
    $total = ($harga * $jumlah) + $biaya_admin;

    // Tambahan harga jam malam (19:00 - 20:30)
    if ($jam >= "19:00" && $jam <= "20:30") {
        $tambahan_jam = 25000 * $jumlah;
        $total += $tambahan_jam;
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Pesan Tiket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <h3 class="text-center mb-4">Pesan Tiket - <?= $film ?></h3>

    <div class="text-center mb-4">
        <img src="img/<?= $img ?>" width="150">
    </div>

    <form method="post">
        <!-- Jam Tayang -->
        <label class="fw-bold">Jam Tayang</label><br>
        <input type="radio" name="jam" value="12:00" required> 12:00
        <input type="radio" name="jam" value="16:00"> 16:00
        <input type="radio" name="jam" value="18:00"> 18:00
        <input type="radio" name="jam" value="19:00"> 19:00
        <input type="radio" name="jam" value="20:30"> 20:30
        <input type="radio" name="jam" value="22:00"> 22:00
        <br><br>

        <!-- Jenis Ruangan -->
        <label class="fw-bold">Jenis Ruangan</label><br>
        <input type="radio" name="ruangan" value="150000" required> VIP - Rp 150.000
        <input type="radio" name="ruangan" value="75000"> Reguler - Rp 75.000
        <br><br>

        <!-- Jumlah Tiket -->
        <label class="fw-bold">Jumlah Tiket</label>
        <input type="number" name="jumlah" class="form-control" min="1" required>

        <!-- Tombol Hitung -->
        <button name="hitung" class="btn btn-primary mt-3">Hitung</button>

        <?php if ($total > 0) { ?>
            <div class="alert alert-success mt-3">
                Total Bayar:
                <b>Rp <?= number_format($total) ?></b>
            </div>

            <button type="button" class="btn btn-success"
            onclick="
            alert(
            'Pesanan Berhasil\n\n' +
            'Judul Film  : <?= $film ?>\n' +
            'Jam Tayang  : <?= $jam ?>\n' +
            'Ruangan     : <?= $ruangan_text ?>\n' +
            'Jumlah Tiket: <?= $jumlah ?>\n' +
            'Biaya Admin : Rp <?= number_format($biaya_admin) ?>\n' +
            'Tambahan Jam: Rp <?= number_format($tambahan_jam) ?>\n' +
            '--------------------------\n' +
            'Total Bayar : Rp <?= number_format($total) ?>'
            );
            window.location.href='index.php';
            ">
            Pesan
            </button>
        <?php } ?>
    </form>
</div>

</body>
</html>
