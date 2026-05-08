<?php
session_start();
include '../models/koneksi.php';

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Password dari form input
    $hashed_password = md5($password); // Jika password di database pakai MD5
    
    // Cek dulu username ada atau tidak
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    // Debugging (hapus setelah selesai)
    echo "<!-- Debug: Username: $username -->";
    echo "<!-- Debug: Password input: $password -->";
    echo "<!-- Debug: Password MD5: $hashed_password -->";
    
    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Cek password (coba berbagai kemungkinan)
        $db_password = $user['password'];
        $login_success = false;
        
        // Cek dengan MD5
        if($db_password == md5($password)) {
            $login_success = true;
        }
        // Cek dengan plain text (jika password disimpan tanpa hash)
        elseif($db_password == $password) {
            $login_success = true;
        }
        
        if($login_success) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect ke index
            header("Location: ../index.php");
            exit;
        } else {
            echo "<script>
                    alert('Password salah! Password di database: $db_password, Password MD5 input: $hashed_password');
                    window.location.href = '../login.php?error=1';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Username tidak ditemukan!');
                window.location.href = '../login.php?error=1';
              </script>";
    }
} else {
    header("Location: ../login.php");
    exit;
}
?>