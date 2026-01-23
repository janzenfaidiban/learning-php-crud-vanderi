<?php
    
        include 'partials/header.php'; 
?>

<main>
    <?php
    // Cek apakah ada parameter 'page' di URL
    if (isset($_GET['page'])) {
        $page = $_GET['page'];

        // Logika untuk menentukan file mana yang dipanggil
        switch ($page) {
            case 'dashboard':
                include "pages/dashboard.php";
                break;
            case 'user_manage':
                include "pages/user_manage.php";
                break;
            case 'gallery_manage':
                include "pages/gallery_manage.php";
                break;
            case 'contact':
                include "pages/contact.php";
                break;
            default:
                echo "<h3>Halaman tidak ditemukan!</h3>";
                break;
        }
    } else {
        // Halaman default jika index.php baru pertama kali dibuka
        include "pages/login.php";
    }
    ?>
</main>

<?php include 'partials/footer.php'; ?>