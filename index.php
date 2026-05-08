<?php
session_start();
include 'models/koneksi.php';
include 'header.php';
include 'menu.php';
?>

<div class="row mt-4">
    <div class="col-md-3">
        <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-9">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'home';
        
        $allowed_pages = ['home', 'about', 'contact', 'level', 'studies'];
        
        if(in_array($page, $allowed_pages)) {
            include $page . '.php';
        } else {
            include 'home.php';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>