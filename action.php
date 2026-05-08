<?php
session_start();
include __DIR__ . '/../models/koneksi.php';

if(isset($_POST['update_profil'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    
    if(!isset($_FILES['foto']) || $_FILES['foto']['error'] == 4) {
        echo "<script>alert('Silakan pilih file foto terlebih dahulu'); window.history.back();</script>";
        exit;
    }
    
    $file = $_FILES['foto'];
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if(!in_array($file_ext, $allowed_ext)) {
        echo "<script>alert('Format file tidak didukung!'); window.history.back();</script>";
        exit;
    }
    
    if($file['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('Ukuran file maksimal 2MB!'); window.history.back();</script>";
        exit;
    }
    
    $nama_file = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '', $username) . '.' . $file_ext;
    $target_dir = __DIR__ . '/../img/';
    
    if(!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . $nama_file;
    
    if(move_uploaded_file($file['tmp_name'], $target_file)) {
        // Hapus foto lama
        $query_old = "SELECT foto_profil FROM users WHERE username = '$username'";
        $result_old = mysqli_query($conn, $query_old);
        if($result_old && mysqli_num_rows($result_old) > 0) {
            $old_data = mysqli_fetch_assoc($result_old);
            $old_foto = $old_data['foto_profil'];
            if(!empty($old_foto) && file_exists(__DIR__ . '/../img/' . $old_foto)) {
                unlink(__DIR__ . '/../img/' . $old_foto);
            }
        }
        
        $query = "UPDATE users SET foto_profil = '$nama_file' WHERE username = '$username'";
        
        if(mysqli_query($conn, $query)) {
            echo "<script>
                    alert('✅ Foto profil berhasil diupdate!');
                    window.location.href = '../profile.php';
                  </script>";
        } else {
            echo "Error database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload file! Error code: " . $file['error'];
    }
} else {
    echo "<script>alert('Akses ditolak!'); window.history.back();</script>";
}
?>