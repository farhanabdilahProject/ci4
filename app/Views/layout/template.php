<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> - UTMJ</title>
    <!-- Menggunakan Bootstrap 5.3.0 yang stabil -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
            padding-top: 20px;
            padding-bottom: 20px;
        }
        footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body>

<!-- Memanggil navigasi -->
<?= $this->include('layout/nav') ?>

<!-- Bagian konten dinamis -->
<div class="container main-content">
    <?= $this->renderSection('content') ?>
</div>

<footer class="footer mt-auto py-3 text-center">
    <div class="container">
        <span class="text-muted">&copy; 2026 Lab Komputer R304 UTMJ by Farhan Abdilah</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
</body>
</html>