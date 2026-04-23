<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    // Ambil data dari form
    $nis = mysqli_real_escape_string($koneksi, $_POST['nis']); 
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']); 
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $telp = mysqli_real_escape_string($koneksi, $_POST['telepon']); 
    $pass = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // 1. Cek apakah username sudah dipakai
    $cek_user = mysqli_query($koneksi, "SELECT username FROM users WHERE username = '$user'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Gagal! Username sudah terdaftar, silakan cari nama lain.'); window.history.back();</script>";
    } 
    // 2. Cek apakah password cocok
    else if ($pass !== $konfirmasi) {
        echo "<script>alert('Konfirmasi kata sandi tidak cocok!'); window.history.back();</script>";
    } 
    else {
        // Hash password supaya aman
        $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
        
        // --- PROSES INPUT KE DUA TABEL ---

        // Masukkan ke tabel USERS (Data untuk Login)
        $query_users = "INSERT INTO users (nis, nama, username, telepon, password, role) 
                        VALUES ('$nis', '$nama', '$user', '$telp', '$pass_hash', 'user')";
        
        // Masukkan ke tabel ALUMNI (Data agar langsung tampil di Dashboard)
        // Disini kita set otomatis angkatan 2026 dan jurusan RPL dulu ya
        $query_alumni = "INSERT INTO alumni (nama, angkatan, jurusan) 
                         VALUES ('$nama', '2026', 'Rekayasa Perangkat Lunak')";

        // Jalankan kedua query
        $simpan_user = mysqli_query($koneksi, $query_users);
        $simpan_alumni = mysqli_query($koneksi, $query_alumni);

        if ($simpan_user && $simpan_alumni) {
            echo "<script>alert('Berhasil daftar! Nama kamu otomatis masuk ke daftar alumni.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Gagal mendaftar, terjadi kesalahan sistem.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Pengaduan Siswa</title>
    <link rel="stylesheet" href="style/index.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="login-card">
        <div class="logo-container">
            <img src="assets/telkom.png" alt="Logo">
        </div>
        <h2>Daftar Akun</h2>
        <p class="subtitle">SMK Telkom Lampung</p>

        <form method="POST">
            <div class="form-group">
                <label>NIS</label>
                <input type="text" name="nis" placeholder="Nomor Induk Siswa" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Buat username unik" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="••••" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Kata Sandi</label>
                <input type="password" name="konfirmasi" placeholder="Ulangi kata sandi" required>
            </div>
            <button type="submit" name="register" class="btn-primary">Buat Akun Sekarang</button>
        </form>
        
        <div class="footer-text">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</body>
</html>