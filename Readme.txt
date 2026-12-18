# ChiliCare

Sistem pakar berbasis IoT untuk memantau kondisi lahan cabai dan memberi rekomendasi penanganan menggunakan metode **Case-Based Reasoning (CBR)**.

## Fitur
- Pemantauan suhu udara dan kelembapan tanah secara berkala dari perangkat ESP32
- Diagnosis kondisi tanaman dengan CBR (pembobotan gejala dan kemiripan kasus)
- Tiga hasil kondisi: baik, kurang baik, dan tidak baik, beserta rekomendasi
- Panel admin untuk mengelola data gejala, bobot, dan aturan
- Halaman pemantauan dan riwayat data

## Teknologi
ESP32 (Arduino), [PHP], [MySQL], HTML/CSS/JavaScript, Bootstrap.

## Cara menjalankan
1. Salin folder proyek ke server lokal (XAMPP atau sejenisnya).
2. Buat database, lalu impor berkas SQL: `[nama-file].sql`.
3. Sesuaikan pengaturan koneksi database di `[nama-file-koneksi].php`.
4. Unggah firmware ke ESP32, lalu atur nama WiFi dan alamat server.
5. Buka `http://localhost/[nama-folder]` di browser.
