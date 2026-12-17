<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
if (!in_array($page, ['dashboard', 'article'], true)) {
    $page = 'dashboard';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="min-vh-100 d-flex flex-column">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm bg-body-tertiary sticky-top bg-primary-subtle">
        <div class="container">
            <a class="navbar-brand" target="_blank" href=".">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=article">Article</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- nav end -->

    <!-- content begin -->
    <section id="content" class="p-5 flex-grow-1">
        <div class="container">
            <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle"><?= htmlspecialchars($page) ?></h4>
            <?php include $page . ".php"; ?>
        </div>
    </section>
    <!-- content end -->

    <!-- footer begin -->
     <footer id="footer" class="text-center p-5 bg-black text-light">
        <div class="container">
            <a href="https://github.com/rizyoff" target="_blank"><i class="bi bi-github h2 p-2 text-white"></i></a>
            <a href="https://www.linkedin.com/in/muhammad-rizky-a84719428/" target="_blank"><i class="bi bi-linkedin h2 p-2 text-white"></i></a>
            <a href="https://wa.me/6285877073296" target="_blank"><i class="bi bi-whatsapp h2 p-2 text-white"></i></a>
            <p class="mb-1">Muhammad Rizky &copy; 2026 .</p>

            <p class="mb-0 small">
                <a href="#home" class="link-light text-decoration-none">Kembali ke atas</a>
            </p>
        </div>
    </footer>
    <!-- footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
