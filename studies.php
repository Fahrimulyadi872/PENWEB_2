<?php
// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger'>Anda harus login terlebih dahulu!</div>";
    exit;
}

// CEK ROLE ADMIN
if ($_SESSION['role'] != 'admin') {
    echo "<div class='alert alert-danger'>Akses ditolak! Hanya admin.</div>";
    exit;
}
// Proses Hapus
if(isset($_GET['hapus_studies'])) {
    $id = $_GET['hapus_studies'];
    $query_foto = mysqli_query($conn, "SELECT foto FROM sekolah WHERE id = $id");
    if($query_foto && mysqli_num_rows($query_foto) > 0) {
        $foto = mysqli_fetch_assoc($query_foto);
        if(!empty($foto['foto']) && file_exists("img/" . $foto['foto'])) {
            unlink("img/" . $foto['foto']);
        }
    }
    mysqli_query($conn, "DELETE FROM sekolah WHERE id = $id");
    echo "<script>alert('Data berhasil dihapus'); window.location.href='index.php?page=studies';</script>";
}

// Proses Tambah
if(isset($_POST['simpan_studies'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $tahun_lulus = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);
    
    $foto_sekolah = '';
    if($_FILES['foto_sekolah']['name']) {
        $foto = $_FILES['foto_sekolah'];
        $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $foto_sekolah = time() . '_' . rand(1000, 9999) . '.' . $ext;
        if(!file_exists('img')) {
            mkdir('img', 0777, true);
        }
        move_uploaded_file($foto['tmp_name'], 'img/' . $foto_sekolah);
    }
    
    // QUERY TANPA KETERANGAN
    $query = "INSERT INTO sekolah (nama_sekolah, jenjang, tahun_lulus, foto) 
            VALUES ('$nama', '$jenjang', '$tahun_lulus', '$foto_sekolah')";
    mysqli_query($conn, $query);
    echo "<script>alert('Data berhasil ditambahkan'); window.location.href='index.php?page=studies';</script>";
}

// Proses Update
if(isset($_POST['update_studies'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $tahun_lulus = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);
    
    $foto_sekolah = $_POST['foto_lama'];
    if($_FILES['foto_sekolah']['name']) {
        $foto = $_FILES['foto_sekolah'];
        $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $foto_sekolah = time() . '_' . rand(1000, 9999) . '.' . $ext;
        move_uploaded_file($foto['tmp_name'], 'img/' . $foto_sekolah);
        
        if(!empty($_POST['foto_lama']) && file_exists("img/" . $_POST['foto_lama'])) {
            unlink("img/" . $_POST['foto_lama']);
        }
    }
    
    $query = "UPDATE sekolah SET 
              nama_sekolah = '$nama',
              jenjang = '$jenjang',
              tahun_lulus = '$tahun_lulus',
              foto = '$foto_sekolah'
              WHERE id = $id";
    mysqli_query($conn, $query);
    echo "<script>alert('Data berhasil diupdate'); window.location.href='index.php?page=studies';</script>";
}

// Ambil data untuk edit
$data_edit = null;
if(isset($_GET['edit_studies'])) {
    $id = $_GET['edit_studies'];
    $result_edit = mysqli_query($conn, "SELECT * FROM sekolah WHERE id = $id");
    $data_edit = mysqli_fetch_assoc($result_edit);
}

// Ambil data untuk detail
$data_detail = null;
if(isset($_GET['detail_studies'])) {
    $id = $_GET['detail_studies'];
    $result_detail = mysqli_query($conn, "SELECT * FROM sekolah WHERE id = $id");
    $data_detail = mysqli_fetch_assoc($result_detail);
}

$data_studies = mysqli_query($conn, "SELECT * FROM sekolah ORDER BY tahun_lulus DESC");
?>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4><i class="bi bi-mortarboard"></i> Manajemen Riwayat Sekolah</h4>
    </div>
    <div class="card-body">
        
        <!-- FORM TAMBAH / EDIT -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?= $data_edit ? 'Edit Data Sekolah' : 'Tambah Data Sekolah'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <?php if($data_edit): ?>
                        <input type="hidden" name="id" value="<?= $data_edit['id']; ?>">
                        <input type="hidden" name="foto_lama" value="<?= $data_edit['foto']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Sekolah/Universitas</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data_edit['nama_sekolah'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenjang Pendidikan</label>
                            <select name="jenjang" class="form-select" required>
                                <option value="">Pilih Jenjang</option>
                                <?php 
                                $jenjang_list = ['TK', 'SD', 'SMP', 'SMA', 'S1', 'S2', 'S3', 'Pesantren'];
                                foreach($jenjang_list as $j):
                                $selected = ($data_edit['jenjang'] ?? '') == $j ? 'selected' : '';
                                ?>
                                <option value="<?= $j; ?>" <?= $selected; ?>><?= $j; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Lulus</label>
                            <input type="text" name="tahun_lulus" class="form-control" placeholder="Contoh: 2025 atau 2021-2025" value="<?= $data_edit['tahun_lulus'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto Sekolah</label>
                            <?php if($data_edit && $data_edit['foto']): ?>
                                <div class="mb-2">
                                    <img src="img/<?= $data_edit['foto']; ?>" width="80" class="rounded border">
                                    <small class="text-muted d-block">Foto saat ini</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <?php if($data_edit): ?>
                            <a href="index.php?page=studies" class="btn btn-secondary">Batal</a>
                            <button type="submit" name="update_studies" class="btn btn-warning">Update Data</button>
                        <?php else: ?>
                            <button type="submit" name="simpan_studies" class="btn btn-primary">Simpan Data</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL DETAIL -->
        <?php if($data_detail): ?>
        <div class="modal fade show" id="detailModal" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title"><i class="bi bi-eye"></i> Detail Sekolah</h5>
                        <a href="index.php?page=studies" class="btn-close btn-close-white"></a>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-5 text-center">
                                <?php if($data_detail['foto'] && file_exists("img/" . $data_detail['foto'])): ?>
                                    <img src="img/<?= $data_detail['foto']; ?>" class="img-fluid rounded shadow" style="max-height: 300px;">
                                <?php else: ?>
                                    <i class="bi bi-image" style="font-size: 8rem; color: #ccc;"></i>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-7">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="35%">Nama Sekolah</th>
                                        <td><?= htmlspecialchars($data_detail['nama_sekolah']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jenjang</th>
                                        <td><?= htmlspecialchars($data_detail['jenjang']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Lulus</th>
                                        <td><?= htmlspecialchars($data_detail['tahun_lulus']); ?></td>
                                    </tr>
                                蜒
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="index.php?page=studies" class="btn btn-secondary">Tutup</a>
                        <a href="index.php?page=studies&edit_studies=<?= $data_detail['id']; ?>" class="btn btn-warning">Edit</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- TABEL DATA -->
        <h5>Data Riwayat Sekolah</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th width="50">No</th>
                        <th width="80">Foto</th>
                        <th>Nama Sekolah</th>
                        <th>Jenjang</th>
                        <th>Tahun Lulus</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if($data_studies && mysqli_num_rows($data_studies) > 0):
                    $no = 1; 
                    while($row = mysqli_fetch_assoc($data_studies)): 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <?php if(!empty($row['foto']) && file_exists("img/" . $row['foto'])): ?>
                                <img src="img/<?= $row['foto']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                            <?php else: ?>
                                <i class="bi bi-image" style="font-size: 2rem; color: #ccc;"></i>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['nama_sekolah']); ?></td>
                        <td><?= htmlspecialchars($row['jenjang']); ?></td>
                        <td><?= htmlspecialchars($row['tahun_lulus']); ?></td>
                        <td>
                            <a href="index.php?page=studies&detail_studies=<?= $row['id']; ?>" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="index.php?page=studies&edit_studies=<?= $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="index.php?page=studies&hapus_studies=<?= $row['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Yakin hapus data ini?')" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                    endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data sekolah. Silakan tambah data baru!</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>