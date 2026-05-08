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
// HAPUS DATA
if (isset($_GET['hapus_level'])) {
    $id = intval($_GET['hapus_level']);

    mysqli_query($conn, "DELETE FROM tingkat WHERE id = $id");

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location.href='index.php?page=level';
    </script>";
}

// TAMBAH DATA
if (isset($_POST['simpan_level'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    mysqli_query($conn, "
        INSERT INTO tingkat(nama_tingkat)
        VALUES('$nama')
    ");

    echo "
    <script>
        alert('Data berhasil ditambahkan');
        window.location.href='index.php?page=level';
    </script>";
}

// UPDATE DATA
if (isset($_POST['update_level'])) {

    $id   = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    mysqli_query($conn, "
        UPDATE tingkat
        SET nama_tingkat='$nama'
        WHERE id=$id
    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location.href='index.php?page=level';
    </script>";
}

// AMBIL DATA EDIT
$data_edit = null;

if (isset($_GET['edit_level'])) {

    $id = intval($_GET['edit_level']);

    $result_edit = mysqli_query($conn, "
        SELECT * FROM tingkat
        WHERE id = $id
    ");

    $data_edit = mysqli_fetch_assoc($result_edit);
}

// AMBIL SEMUA DATA
$data_level = mysqli_query($conn, "
    SELECT * FROM tingkat
    ORDER BY id ASC
");
?>

<div class="card shadow-sm border-0">

    <!-- HEADER -->
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">
            <i class="bi bi-book"></i>
            Manajemen Jenjang Pendidikan
        </h4>
    </div>

    <div class="card-body">

        <!-- FORM -->
        <div class="card mb-4 shadow-sm">

            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <?= $data_edit ? 'Edit Jenjang' : 'Tambah Jenjang'; ?>
                </h5>
            </div>

            <div class="card-body">

                <form method="POST">

                    <?php if ($data_edit): ?>
                        <input type="hidden" name="id" value="<?= $data_edit['id']; ?>">
                    <?php endif; ?>

                    <div class="row g-2">

                        <div class="col-md-8">
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Contoh: TK, SD, SMP, SMA"
                                value="<?= $data_edit['nama_tingkat'] ?? ''; ?>"
                                required
                            >
                        </div>

                        <div class="col-md-4">

                            <?php if ($data_edit): ?>

                                <div class="d-flex gap-2">

                                    <a href="index.php?page=level"
                                       class="btn btn-secondary w-50">
                                        Batal
                                    </a>

                                    <button type="submit"
                                            name="update_level"
                                            class="btn btn-warning w-50">
                                        Update
                                    </button>

                                </div>

                            <?php else: ?>

                                <button type="submit"
                                        name="simpan_level"
                                        class="btn btn-primary w-100">
                                    Tambah Data
                                </button>

                            <?php endif; ?>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary text-center">

                    <tr>
                        <th width="60">No</th>
                        <th>Nama Jenjang</th>
                        <th width="200">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($data_level) > 0): ?>

                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($data_level)): ?>

                            <tr>

                                <td class="text-center">
                                    <?= $no++; ?>
                                </td>

                                <td>
                                    <?= $row['nama_tingkat']; ?>
                                </td>

                                <td class="text-center">

                                    <a href="index.php?page=level&edit_level=<?= $row['id']; ?>"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <a href="index.php?page=level&hapus_level=<?= $row['id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="3" class="text-center text-muted">
                                Belum ada data jenjang pendidikan
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>