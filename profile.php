<?php
session_start();
include 'models/koneksi.php';
include 'header.php';  // header.php ada di root folder

// Tarik data profil
$username_admin = 'Alfath'; 
$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username_admin'");
$row = mysqli_fetch_assoc($query);

$nama_tampil = $row['nama_lengkap'] ?? 'Alfath D.A';
$foto_db = $row['foto_profil'] ?? '';
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!-- Card Profil -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold py-3">
        <h3 class="mb-0"><i class="bi bi-person-lines-fill"></i> Halaman Profil</h3>
    </div>
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <?php 
                    $path = "img/" . $foto_db;
                    $default_avatar = "https://ui-avatars.com/api/?name=" . urlencode($nama_tampil) . "&background=0D6EFD&color=fff";
                    
                    if(!empty($foto_db) && file_exists($path) && filesize($path) > 0) {
                        $src = $path . "?t=" . time();
                    } else {
                        $src = $default_avatar;
                    }
                ?>
                <img src="<?= $src; ?>" class="rounded-circle border shadow" 
                    style="width: 200px; height: 200px; object-fit: cover;">
                
                <?php if ($is_admin) : ?>
                <div class="mt-3">
                    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGantiFoto">
                        <i class="bi bi-camera-fill"></i> Ganti Foto Profil
                    </button>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <h2 class="fw-bold"><?= $nama_tampil; ?></h2>
                <p class="text-muted">Halo! Saya <?= $nama_tampil; ?>, mahasiswa di STT Nurul Fikri jurusan Teknik Informatika 2025.</p>
                <p class="text-muted">Saat ini saya sedang mendalami pengembangan aplikasi web sekaligus membuat project yang diberikan oleh dosen pengampu pemweb dengan menggunakan PHP, Laravel, dan Bootstrap.</p>
                <p><i class="bi bi-geo-alt-fill text-danger"></i> Kampus B STT Nurul Fikri, Indonesia</p>
                
                <a href="https://github.com/alfathd" target="_blank" class="btn btn-outline-secondary">
                    <i class="bi bi-github"></i> GitHub Saya
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ganti Foto -->
<?php if ($is_admin) : ?>
<div class="modal fade" id="modalGantiFoto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="controller/action.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Ganti Foto Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="username" value="Alfath">
                    <div class="mb-3">
                        <label class="form-label">Pilih Foto Baru</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG, GIF | Maksimal 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="update_profil" class="btn btn-primary">Upload & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
include 'footer.php'; // Jangan lupa include footer
?>