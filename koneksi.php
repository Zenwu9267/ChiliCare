<?php
$servername = "localhost"; // Ganti dengan nama server database Anda
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "webchili"; // Ganti dengan nama database Anda

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query untuk membaca data dari tabel sensor
$sql = "SELECT id, suhu, kelembaban, kesuburan FROM sensor";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data untuk setiap baris
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Suhu: " . $row["suhu"] . "°C - Kelembaban: " . $row["kelembaban"] . "% - Kesuburan: " . $row["kesuburan"] . "<br>";
    }
} else {
    echo "Tidak ada data pada tabel sensor.";
}

// Menutup koneksi
$conn->close();
