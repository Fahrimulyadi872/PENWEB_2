<?php
echo "<h2>Test Koneksi dan Struktur</h2>";

// Test path koneksi
$koneksi_file = __DIR__ . '/models/koneksi.php';
echo "<p>1. Cek file koneksi.php: " . (file_exists($koneksi_file) ? "✅ Ada" : "❌ Tidak ada") . "</p>";

if(file_exists($koneksi_file)) {
    include $koneksi_file;
    
    echo "<p>2. Cek koneksi database: " . (isset($conn) && $conn ? "✅ Berhasil" : "❌ Gagal") . "</p>";
    
    // Test query
    $query = mysqli_query($conn, "SELECT * FROM users");
    if($query) {
        echo "<p>3. Query users: ✅ Berhasil, ditemukan " . mysqli_num_rows($query) . " user</p>";
        
        while($row = mysqli_fetch_assoc($query)) {
            echo "- Username: " . $row['username'] . " | Foto: " . ($row['foto_profil'] ?: 'belum ada') . "<br>";
        }
    } else {
        echo "<p>3. Query users: ❌ Gagal - " . mysqli_error($conn) . "</p>";
    }
}

// Test folder img
$img_folder = __DIR__ . '/img';
echo "<p>4. Cek folder img: " . (file_exists($img_folder) ? "✅ Ada" : "❌ Tidak ada") . "</p>";
if(file_exists($img_folder)) {
    $files = scandir($img_folder);
    echo "<p>Isi folder img: " . (count($files) - 2) . " file</p>";
}
?>