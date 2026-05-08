<?php
// Cek login
if(!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger'>Anda harus login terlebih dahulu!</div>";
    exit;
}

// Proses Hapus
if(isset($_GET['hapus_pengalaman'])) {
    $id = $_GET['hapus_pengalaman'];
    mysqli_query($conn, "DELETE FROM pengalaman WHERE id = $id");
    echo "<script>alert('Data berhasil dihapus'); window.location.href='index.php?page=pengalaman';</script>";
}

// Proses Tambah
if(isset($_POST['simpan_pengalaman'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = "INSERT INTO pengalaman (judul, tahun, deskripsi) VALUES ('$judul', '$tahun', '$deskripsi')";
    mysqli_query($conn, $query);
    echo "<script>alert('Data berhasil ditambahkan'); window.location.href='index.php?page=pengalaman';</script>";
}

$data_pengalaman = mysqli_query($conn, "SELECT * FROM pengalaman ORDER BY tahun DESC");
?>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4><i class="bi bi-briefcase"></i> Manajemen Pengalaman</h4>
    </div>
    <div class="card-body">
        <!-- Form Tambah -->
        <form method="POST" class="mb-5">
            <h5>Tambah Pengalaman</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Judul Pengalaman</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Ketua Himpunan Mahasiswa" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tahun</label>
                    <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2024-2025" required>
                </div>
                <div class="col-12 mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control" placeholder="Ceritakan pengalaman Anda..." required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" name="simpan_pengalaman" class="btn btn-primary">Simpan Pengalaman</button>
                </div>
            </div>
        </form>

        <hr>

        <!-- Tabel Data -->
        <h5>Daftar Pengalaman</h5>
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tahun</th>
                    <th>Deskripsi</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($data_pengalaman && mysqli_num_rows($data_pengalaman) > 0):
                $no = 1; 
                while($row = mysqli_fetch_assoc($data_pengalaman)): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= htmlspecialchars($row['tahun']); ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                    <td>
                        <a href="?page=pengalaman&hapus_pengalaman=<?= $row['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Yakin hapus data ini?')">
                           <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php 
                endwhile;
                else: 
                ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data pengalaman. Silakan tambah data baru!</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>