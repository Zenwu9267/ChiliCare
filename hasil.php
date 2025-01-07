<?php
session_start();

// Ambil data dari process_sensor.php
$sensorData = file_get_contents('process_sensor.php');
$sensorData = json_decode($sensorData, true);

// Periksa apakah data valid
if ($sensorData && isset($sensorData['suhu'], $sensorData['kelembaban'], $sensorData['kesuburan'])) {
    $suhu = $sensorData['suhu'];
    $kelembaban = $sensorData['kelembaban'];
    $kesuburan = $sensorData['kesuburan'];

    // Logika untuk menentukan hasil
    if ($suhu > 30 && $kelembaban < 40 && $kesuburan <= 5) {
        $hasil = "Tanaman memerlukan perawatan intensif!";
    } elseif ($suhu >= 20 && $kelembaban >= 40 && $kesuburan > 5) {
        $hasil = "Kondisi tanaman optimal.";
    } else {
        $hasil = "Kondisi tanaman memerlukan perhatian lebih.";
    }
} else {
    $hasil = "Gagal mengambil data sensor.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Perhitungan</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="mt-5">Hasil Perhitungan</h1>
        <div class="alert alert-info" role="alert">
            <h2><?php echo $hasil; ?></h2>
        </div>
        <p><strong>Suhu:</strong> <?php echo $suhu ?? 'N/A'; ?> °C</p>
        <p><strong>Kelembaban:</strong> <?php echo $kelembaban ?? 'N/A'; ?> %</p>
        <p><strong>Kesuburan:</strong> <?php echo $kesuburan ?? 'N/A'; ?></p>
        <a href="perhitungan.php" class="btn btn-secondary">Kembali</a>
    </div>
</body>

</html>