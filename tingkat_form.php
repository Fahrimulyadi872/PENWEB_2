<h3>Tambah Tingkat Pendidikan</h3>
<hr>
<form action="controller/tingkat_proses.php" method="POST">
    <div class="mb-3">
        <label>Nama Tingkat</label>
        <input type="text" name="nama_tingkat" class="form-control" placeholder="Contoh: SMA, S1, dsb" required>
    </div>
    <button type="submit" name="tambah" class="btn btn-primary">Simpan Data</button>
    <a href="index.php?page=tingkat" class="btn btn-secondary">Kembali</a>
</form>