<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-link-45deg"></i> Navigasi</h5>
    </div>
    <div class="list-group list-group-flush">
        <a href="index.php?page=home" class="list-group-item list-group-item-action">
            <i class="bi bi-house"></i> Home
        </a>
        <a href="index.php?page=about" class="list-group-item list-group-item-action">
            <i class="bi bi-person"></i> About Me
        </a>
        <a href="index.php?page=contact" class="list-group-item list-group-item-action">
            <i class="bi bi-envelope"></i> Contact Me
        </a>
        <a href="index.php?page=level" class="list-group-item list-group-item-action">
            <i class="bi bi-book"></i> Level Pendidikan
        </a>
        <a href="index.php?page=studies" class="list-group-item list-group-item-action">
            <i class="bi bi-mortarboard"></i> Riwayat Studi
        </a>
    </div>
</div>

<div class="card shadow-sm mt-3">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Info</h5>
    </div>
    <div class="card-body">
        <p><i class="bi bi-calendar"></i> <?= date('d F Y') ?></p>
        <p><i class="bi bi-clock"></i> <?= date('H:i:s') ?></p>
    </div>
</div>